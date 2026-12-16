<?php

namespace App\Console\Commands;

use App\Http\Controllers\Site\CareerController;
use App\Http\Controllers\Site\ContactController;
use App\Mail\CareerMail;
use App\Mail\DemoMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Sunucuda mail ayarlarının çalışıp çalışmadığını denemek için örnek mail gönderir.
 * Kullanım: php artisan demo:test-mail             (demo talebi maili, admin'deki demo-request-mail adresine)
 *           php artisan demo:test-mail --kariyer   (iş başvurusu maili, admin'deki career-mail adresine)
 *           php artisan demo:test-mail --to=ad@x   (belirtilen adrese)
 */
class DemoTestMail extends Command
{
    protected $signature = 'demo:test-mail
        {--kariyer : Demo talebi yerine örnek iş başvurusu maili gönder}
        {--to= : Alıcı e-posta adresi (boşsa admin ayarındaki alıcılar)}';

    protected $description = 'Örnek bir demo talebi / iş başvurusu maili göndererek mail ayarlarını test eder';

    public function handle()
    {
        $career = (bool) $this->option('kariyer');
        $to = $this->option('to')
            ? [$this->option('to')]
            : ($career ? CareerController::careerRecipients() : ContactController::demoRecipients());

        $common = [
            'is_test' => true,
            'name' => 'Test',
            'surname' => 'Kullanıcı',
            'email' => 'test@example.com',
            'phone' => '+90 555 000 00 00',
            'lang' => 'Türkçe',
            'date' => now()->timezone('Europe/Istanbul')->format('d.m.Y H:i'),
        ];

        $mail = $career
            ? new CareerMail($common + ['job_title' => 'Test Pozisyonu'])
            : new DemoMail($common + [
                'msg' => "Bu bir test mailidir.\nDemo talep formu mail ayarlarını kontrol etmek için gönderildi.",
                'page' => config('app.url'),
            ]);

        try {
            Mail::to($to)->send($mail);
        } catch (\Throwable $e) {
            $this->error('Mail gönderilemedi: ' . $e->getMessage());
            return 1;
        }

        $this->info(($career ? 'İş başvurusu' : 'Demo talebi') . ' test maili gönderildi: ' . implode(', ', $to));
        return 0;
    }
}
