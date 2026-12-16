<?php

namespace App\Http\Controllers\Site;

use DB;
use Str;
use Mail;
use Illuminate\Support\Facades\Log;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Staff;
use App\Models\JobFaq;
use App\Models\Office;
use App\Models\Category;
use App\Models\Reference;
use App\Models\AboutusCard;
use App\Mail\NewsletterMail;
use App\Models\Subscription;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index(Request $r)
    {
        $lang = App::getLocale();

        if ($r->has('office_guid')) {
            $d['o_guid'] = $r->office_guid;
            $d['references'] = Reference::orderBy('queue', 'ASC')->where('is_active', '1')->get();
            if ($r->office_guid != 'all') {
                $d['staff'] = Staff::where('office_guid', $r->office_guid)->where('is_active', '1')->orderBy('queue', 'ASC')->get();
            } else {
                $d['staff'] = Staff::where('is_active', '1')->orderBy('queue', 'ASC')->get();
            }
            $d['news'] = News::published()->where('lang_code', $lang)->orderBy('queue', 'asc')->orderBy('created_at', 'DESC')->limit(9)->get();
            $d['news_categories'] = NewsCategory::where('lang_code', $lang)->where('slug', '<>', 'tum-haberler')->get()->keyBy('nc_guid');
            $d['offices'] = Office::with('city')->where('lang_code', $lang)->where('is_active', 1)->orderBy('queue', 'asc')->get();
            $d['aboutus_cards'] = AboutusCard::where('lang_code', $lang)->get();
            $d['languages'] = Language::where('is_active', 1)->get();
            return view('frontend.page.dashboard', $d);
        } else {
            $d['o_guid'] = null;
            $d['references'] = Reference::orderBy('queue', 'ASC')->where('is_active', '1')->get();
            $d['staff'] = Staff::where('is_active', '1')->orderBy('queue', 'ASC')->get();
            $d['news'] = News::published()->where('lang_code', $lang)->orderBy('queue', 'asc')->orderBy('created_at', 'DESC')->limit(9)->get();
            $d['news_categories'] = NewsCategory::where('lang_code', $lang)->where('slug', '<>', 'tum-haberler')->get()->keyBy('nc_guid');
            $d['offices'] = Office::with('city')->where('lang_code', $lang)->where('is_active', 1)->orderBy('queue', 'asc')->get();
            $d['aboutus_cards'] = AboutusCard::where('lang_code', $lang)->get();
            $d['languages'] = Language::where('is_active', 1)->get();
            return view('frontend.page.dashboard', $d);
        }
    }

    public function faqs()
    {
        $lang = App::getLocale();
        
        $d['faq'] = JobFaq::where('lang_code', $lang)->get();
        $d['faq'] = $d['faq']->sortBy('queue')->values();
        $title = \App\Models\StaticText::where('key', 'sss-metin')->where('lang_code', $lang)->value('value');
        $d['page_title'] = trim(strip_tags((string) $title)) ?: 'Sık Sorulan Sorular';
        return view('frontend.page.faqs', $d);
    }

    public function subscription(Request $r)
    {
        $validator = \Validator::make($r->all(), ['email' => 'required|email|max:150']);
        if ($validator->fails()) {
            return redirect()->back()->with('error', $this->localText('demo-hata-eposta', 'Lütfen geçerli bir e-posta adresi giriniz.'));
        }
        if ($problem = $this->emailProblem($r->email)) {
            return redirect()->back()->with('error', $problem);
        }

        $check = Subscription::where("email", $r->email)->first();
        if (!is_null($check)) {
            return redirect()->back()->with('error', $this->localText('bulten-kayitli', 'Girmiş olduğunuz e-posta adresi e-bülten listesinde mevcuttur.'));
        }

        $subscription = new Subscription();
        $subscription->subscription_guid = Str::uuid();
        $subscription->email = $r->email;
        $subscription->save();

        $array = [];

        // Müşteriye giden mail yalnızca kurumsal (@egeria.com.tr) bir gönderen adresi ayarlıysa gönderilir;
        // gmail vb. bir hesapla müşteriye mail gitmesin.
        $from = strtolower((string) config('mail.from.address'));
        if (str_ends_with($from, '@egeria.com.tr')) {
            try {
                Mail::to($r->email)->send(new NewsletterMail($array));
            } catch (\Throwable $th) {
                Log::error('E-bülten hoş geldin maili gönderilemedi', ['error' => $th->getMessage()]);
            }
        }

        return redirect()->back()->with('success', $this->localText('bulten-basarili', 'Abonelik işleminiz başarıyla gerçekleşti.'));
    }
}
