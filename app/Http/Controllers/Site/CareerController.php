<?php

namespace App\Http\Controllers\Site;

use Str;
use Mail;
use App\Models\Job;
use App\Models\Social;
use App\Models\Office;
use App\Mail\CareerMail;
use App\Models\JobApply;
use App\Models\CareerPage;
use App\Models\JobCategory;
use App\Models\StaticText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Models\SystemSetting;
use App\Http\Controllers\Controller;
use App\Support\Phone;
use App\Support\CvFiles;
use Illuminate\Support\Facades\Log;

class CareerController extends Controller
{
    /** Genel başvuru ilanının kategorisi: listede ayrı bir bant olarak gösterilir */
    private const GENERAL_SLUG = 'genel-basvuru';

    public function home()
    {
        return view('frontend.page.career', $this->listData(App::getLocale(), null));
    }

    public function filter($slug)
    {
        $lang = App::getLocale();
        $category = JobCategory::where('slug', $slug)->where('lang_code', $lang)->first();
        if (is_null($category) || $slug === self::GENERAL_SLUG) {
            return redirect()->route('career');
        }

        return view('frontend.page.career', $this->listData($lang, $category));
    }

    private function listData(string $lang, $category): array
    {
        $categories = JobCategory::where('lang_code', $lang)->get();
        $general = $categories->firstWhere('slug', self::GENERAL_SLUG);

        $active = Job::where('lang_code', $lang)->where('is_active', 1)->with('offices.office')
            ->orderByDesc('created_at')->get();

        // genel başvuru ilanı listede değil, ayrı bantta gösterilir
        $generalJob = $general ? $active->firstWhere('jc_guid', $general->jc_guid) : null;
        $jobs = $active->reject(function ($j) use ($general) {
            return $general && $j->jc_guid === $general->jc_guid;
        })->values();

        // filtrede yalnızca ilanı olan kategoriler
        $counts = $jobs->countBy('jc_guid');
        $d['job_categories'] = $categories->filter(function ($c) use ($counts) {
            return $counts->has($c->jc_guid);
        })->each(function ($c) use ($counts) {
            $c->jobs_total = $counts->get($c->jc_guid);
        })->values();
        $d['jobs_total'] = $jobs->count();
        $d['categories_by_guid'] = $categories->keyBy('jc_guid');
        $d['jobs'] = $category ? $jobs->where('jc_guid', $category->jc_guid)->values() : $jobs;
        $d['jc_guid'] = $category ? $category->jc_guid : null;
        $d['general_job'] = $generalJob;
        $d['office_count'] = Office::count();
        $d['linkedin_url'] = optional(Social::where('is_active', '1')->where('title', 'like', '%linkedin%')->first())->link;

        $page = CareerPage::where('lang_code', $lang)->first();
        $d['page_title'] = optional(StaticText::where('key', 'kariyer')->where('lang_code', $lang)->first())->value ?: 'Kariyer';
        $d['shortlink_title'] = $d['page_title'];
        $d['title'] = optional($page)->title;
        // panelden gelen metin satır içi stil ve boş paragraf taşıyor; düz metin olarak gösterilir
        $d['subtitle'] = trim(html_entity_decode(strip_tags((string) optional($page)->subtitle), ENT_QUOTES, 'UTF-8'));

        return $d;
    }

    public function detail($slug)
    {
        $lang = App::getLocale();

        $d['job_detail'] = Job::where('slug', $slug)->where('lang_code', $lang)->with('offices.office')->first();
        if (is_null($d['job_detail'])) {
            // İlan bu dilde yoksa (ör. dil değiştirilince) 404 yerine kariyer sayfasına; hiçbir dilde yoksa 404
            abort_unless(Job::where('slug', $slug)->exists(), 404);

            return redirect()->route('career');
        }
        $d['job_category'] = JobCategory::where('jc_guid', $d['job_detail']->jc_guid)->where('lang_code', $lang)->first();
        $d['office_count'] = Office::count();
        $formTitle = optional(StaticText::where('key', 'basvuru-formu')->where('lang_code', $lang)->first())->value ?: 'Başvuru Formu';
        $d['page_title'] = $d['job_detail']->title . ' - ' . $formTitle;
        $d['shortlink_title'] = $d['page_title'];

        return view('frontend.page.job_apply', $d);
    }

    /** Hata mesajlarında formdaki alan adları kullanılır ("surname alanı" yerine "Soyisim alanı") */
    private function applyAttributes(): array
    {
        $lang = App::getLocale();
        $labels = StaticText::where('lang_code', $lang)->whereIn('key', ['isim', 'soyisim', 'e-posta', 'telefon'])->pluck('value', 'key');

        return [
            'name' => $labels->get('isim', 'İsim'),
            'surname' => $labels->get('soyisim', 'Soyisim'),
            'email' => $labels->get('e-posta', 'E-Posta'),
            'phone' => $labels->get('telefon', 'Telefon'),
            'cv' => 'CV',
        ];
    }

    /** İş başvurusu maillerinin alıcıları: admin'deki "career-mail" ayarı (virgülle birden fazla yazılabilir); boşsa ik@. */
    public static function careerRecipients(): array
    {
        $value = (string) SystemSetting::where('s_key', 'career-mail')->value('s_value');
        $list = array_values(array_filter(array_map('trim', explode(',', $value)), function ($a) {
            return filter_var($a, FILTER_VALIDATE_EMAIL);
        }));
        return $list ?: ['ik@egeria.com.tr'];
    }

    public function job_apply(Request $r)
    {
        $valid = $r->validate([
            'job_guid' => 'required|exists:jobs,job_guid',
            'name' => 'required|string|max:100',
            'surname' => 'required|string|max:100',
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\s-]{7,30}$/'],
            'email' => ['bail', 'required', 'email', 'max:150', function ($attribute, $value, $fail) {
                if ($problem = $this->emailProblem($value)) {
                    $fail($problem);
                }
            }],
            'cv' => 'required|file|mimes:pdf,doc,docx|max:10240',
            // "required" olmadan bu kural, alan hiç gönderilmezse atlanıyordu
            'g-recaptcha-response' => 'required|recaptcha',
        ], [
            'cv.mimes' => $this->localText('basvuru-hata-cv-tur', 'CV dosyası PDF, DOC veya DOCX formatında olmalıdır.'),
            'cv.max' => $this->localText('basvuru-hata-cv-boyut', 'CV dosyası en fazla 10 MB olabilir.'),
            'g-recaptcha-response.required' => $this->localText('demo-hata-robot', 'Lütfen robot olmadığınızı doğrulayın.'),
            'g-recaptcha-response.recaptcha' => $this->localText('form-hata-robot-basarisiz', 'Robot doğrulaması başarısız oldu, lütfen tekrar deneyin.'),
            'email.email' => ':attribute geçerli bir e-posta adresi olmalıdır.',
        ], $this->applyAttributes());

        // Telefonu sayfa diline göre standart biçime getir (+90 ... / +359 ...)
        $r->merge(['phone' => Phone::format($r->phone, Phone::defaultCodeForLang(App::getLocale()))]);

        $apply = new JobApply();
        $apply->ja_guid = Str::uuid();
        $apply->job_guid = $r->job_guid;
        $apply->name = $r->name;
        $apply->surname = $r->surname;
        $apply->fullname = $r->name . ' ' . $r->surname;
        $apply->phone = $r->phone;
        $apply->email = $r->email;
        $apply->readed = '0';

        // CV kişisel veridir: web'den erişilemeyen klasöre, tahmin edilemeyen bir isimle kaydedilir
        $filename = CvFiles::store($r->file('cv'));
        $apply->cv = $filename;

        $apply->save();

        // Başvuruyu İK ekibine CV ekli mail olarak ilet
        $langNames = ['tr' => 'Türkçe', 'en' => 'English', 'bg' => 'Български'];
        $lang = App::getLocale();
        $mailaddr = self::careerRecipients();
        try {
            Mail::to($mailaddr)->send(new CareerMail([
                'name' => $r->name,
                'surname' => $r->surname,
                'phone' => $r->phone,
                'email' => $r->email,
                'job_title' => (string) Job::where('job_guid', $r->job_guid)->value('title'),
                'lang' => $langNames[$lang] ?? strtoupper($lang),
                'date' => $apply->created_at->timezone('Europe/Istanbul')->format('d.m.Y H:i'),
                'apply_id' => $apply->id,
                'attach' => $filename,
            ]));
        } catch (\Throwable $th) {
            // Adaya hata gösterilmez (başvuru kaydedildi) ama log'a yazılır
            Log::error('İş başvurusu maili gönderilemedi', [
                'job_apply_id' => $apply->id,
                'to' => $mailaddr,
                'error' => $th->getMessage(),
            ]);
        }

        return redirect()->back()->with('success', $this->localText('basvuru-basarili', 'İş başvurunuz başarıyla alınmıştır.'));
    }
}
