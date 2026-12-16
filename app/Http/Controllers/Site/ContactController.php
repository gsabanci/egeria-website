<?php

namespace App\Http\Controllers\Site;

use Str;
use Mail;
use Validator;
use App\Mail\DemoMail;
use App\Models\Office;
use App\Models\Contact;
use App\Models\DemoReq;
use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Models\SystemSetting;
use App\Http\Controllers\Controller;
use App\Support\Phone;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function home()
    {
        $lang = App::getLocale();

        $d['offices']=Office::with('city')->where('lang_code', $lang)->where('is_active',1)->get();
        $title = \App\Models\StaticText::where('key', 'bize-ulasin')->where('lang_code', $lang)->value('value');
        $d['page_title'] = trim(strip_tags((string) $title)) ?: 'İletişim';
        $d['shortlink_title'] = $d['page_title'];
        $d['google_maps_api_key'] = config('app.google_maps_api_key');
        return view('frontend.page.contact', $d);
    }
    public function send_form(Request $r)
    {
        $valid = $r->validate([
            'name' => 'required|string|max:100',
            'surname' => 'required|string|max:100',
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\s-]{7,30}$/'],
            'email' => ['bail', 'required', 'email', 'max:150', function ($attribute, $value, $fail) {
                if ($problem = $this->emailProblem($value)) {
                    $fail($problem);
                }
            }],
            'company_name' => 'required|string|max:150',
            'msg' => 'nullable|string|max:5000',
            // "required" olmadan bu kural, alan hiç gönderilmezse atlanıyordu
            'g-recaptcha-response' => 'required|recaptcha',
        ], [
            'g-recaptcha-response.required' => $this->localText('demo-hata-robot', 'Lütfen robot olmadığınızı doğrulayın.'),
            'g-recaptcha-response.recaptcha' => $this->localText('form-hata-robot-basarisiz', 'Robot doğrulaması başarısız oldu, lütfen tekrar deneyin.'),
        ]);

        // Telefonu sayfa diline göre standart biçime getir (+90 ... / +359 ...)
        $r->merge(['phone' => Phone::format($r->phone, Phone::defaultCodeForLang(App::getLocale()))]);

        $array=[
            'name'=>$r->name,
            'surname'=>$r->surname,
            'phone'=>$r->phone,
            'email'=>$r->email,
            'company_name'=>$r->company_name,
            'msg'=>$r->msg,
        ];

        $mailaddr = SystemSetting::where("s_key","contact-mail")->first()->s_value;

        try {
            Mail::to($mailaddr)->send(new ContactMail($array));
        } catch (\Throwable $th) {
            //throw $th;
        }
        $this->sendWebhook("egeria.com.tr İletişim Formu \n Ad Soyad: {$r->name} {$r->surname}\nE-posta: {$r->email}\nTelefon: {$r->phone}\nŞirket: {$r->company_name}\nNotlar: {$r->msg}");

        return redirect()->back()->with('success', $this->localText('iletisim-basarili', 'İletişim talebiniz başarıyla alınmıştır.'));
    }

    /** Demo talebi maillerinin alıcıları. Admin'deki "demo-request-mail" ayarı (virgülle birden fazla adres yazılabilir); boşsa satis@. */
    public static function demoRecipients(): array
    {
        $value = (string) SystemSetting::where('s_key', 'demo-request-mail')->value('s_value');
        $list = array_values(array_filter(array_map('trim', explode(',', $value)), function ($a) {
            return filter_var($a, FILTER_VALIDATE_EMAIL);
        }));
        return $list ?: ['satis@egeria.com.tr'];
    }

    public function send_req(Request $r)
    {

        $validator = Validator::make($r->all(), [
            'name' => 'required|string|max:100',
            'surname' => 'required|string|max:100',
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\s-]{7,30}$/'],
            'email' => 'required|email|max:150',
            'msg' => 'required|string|max:5000',
            // Robot doğrulaması sunucuda da yapılır (önceden yalnızca tarayıcıda kontrol ediliyordu)
            'g-recaptcha-response' => 'required|recaptcha',
        ]);

        if ($validator->fails()) {
            $d['result'] = 400;
            $captchaFailed = $validator->errors()->has('g-recaptcha-response');
            $d['msg'] = $this->localText($captchaFailed ? 'demo-hata-robot' : 'demo-hata-alanlar',
                $captchaFailed ? 'Lütfen “Ben robot değilim” kutusunu işaretleyin.' : 'Lütfen tüm alanları eksiksiz doldurunuz ve geçerli bilgiler girdiğinizden emin olunuz.');
            return response()->json($d, 200);
        } else {
            if ($problem = $this->emailProblem($r->email)) {
                return response()->json(['result' => 400, 'msg' => $problem], 200);
            }

            // Telefon maskesiz, yazıldığı gibi kaydedilir (yalnızca fazla boşluklar temizlenir)
            $r->merge(['phone' => preg_replace('/\s+/', ' ', trim((string) $r->phone))]);
            $m=new DemoReq();
            $m->req_guid=Str::uuid();
            $m->name=$r->name;
            $m->surname=$r->surname;
            $m->phone=$r->phone;
            $m->email=$r->email;
            $m->message = $r->msg;
            $m->save();
    
            // Talebi satış ekibine form şeklinde mail olarak ilet
            $langNames = ['tr' => 'Türkçe', 'en' => 'English', 'bg' => 'Български'];
            $lang = App::getLocale();
            $mailaddr = self::demoRecipients();
            try {
                Mail::to($mailaddr)->send(new DemoMail([
                    'name' => $r->name,
                    'surname' => $r->surname,
                    'phone' => $r->phone,
                    'email' => $r->email,
                    'msg' => $r->msg,
                    'lang' => $langNames[$lang] ?? strtoupper($lang),
                    'page' => $r->headers->get('referer'),
                    'date' => $m->created_at->timezone('Europe/Istanbul')->format('d.m.Y H:i'),
                    'req_id' => $m->id,
                ]));
            } catch (\Throwable $th) {
                // Kullanıcıya hata gösterilmez (talep veritabanına kaydedildi) ama log'a yazılır
                Log::error('Demo talebi maili gönderilemedi', [
                    'demo_req_id' => $m->id,
                    'to' => $mailaddr,
                    'error' => $th->getMessage(),
                ]);
            }

            $this->sendWebhook("egeria.com.tr Demo Talebi \n Ad Soyad: {$r->name} {$r->surname}\nE-posta: {$r->email}\nTelefon: {$r->phone}\nŞirket: EGERIA\nNotlar: {$r->msg}");
    
            $d['result'] = 200;
            $d['msg'] = $this->localText('demo-basarili', 'Demo talebiniz başarıyla alınmıştır.');
            return response()->json($d, 200);
        }
    }

    /**
     * Form bildirimini webhook servisine gönderir.
     * Kişisel veriler (ad, e-posta, telefon, mesaj) log dosyasına yazılmaz.
     */
    private function sendWebhook(string $notifyText): void
    {
        $webhookUrl = config('app.webhook_url');
        $webhookAuth = config('app.webhook_auth');
        $customerId = config('app.webhook_customer_id');
        $personId = config('app.webhook_person_id');

        if (!($webhookUrl && $webhookAuth && $customerId && $personId)) {
            Log::warning('Webhook configuration incomplete', [
                'webhook_url' => $webhookUrl ? 'SET' : 'NOT SET',
                'webhook_auth' => $webhookAuth ? 'SET' : 'NOT SET',
                'customer_id' => $customerId ? 'SET' : 'NOT SET',
                'person_id' => $personId ? 'SET' : 'NOT SET',
            ]);
            return;
        }

        try {
            $response = Http::timeout(10)->withHeaders([
                'Authorization' => 'Basic ' . $webhookAuth,
                'Content-Type' => 'application/json',
                'User-Agent' => 'Laravel-Webhook/1.0',
            ])->post($webhookUrl, [
                'NotifyText' => $notifyText,
            ]);

            if (!$response->successful()) {
                Log::warning('Webhook request failed', ['status' => $response->status()]);
            }
        } catch (\Throwable $th) {
            // Webhook hatası uygulamayı durdurmaz
            Log::error('Webhook error: ' . $th->getMessage());
        }
    }
}
