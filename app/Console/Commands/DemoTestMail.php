<?php

namespace App\Console\Commands;

use App\Http\Controllers\Site\ContactController;
use App\Mail\DemoMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Sunucuda mail ayarlarının çalışıp çalışmadığını denemek için örnek bir demo talebi maili gönderir.
 * Kullanım: php artisan demo:test-mail            (admin'deki demo-request-mail adresine)
 *           php artisan demo:test-mail --to=ad@x  (belirtilen adrese)
 */
class DemoTestMail extends Command
{
    protected $signature = 'demo:test-mail {--to= : Alıcı e-posta adresi (boşsa demo talebi alıcıları)}';

    protected $description = 'Örnek bir demo talebi maili göndererek mail ayarlarını test eder';

    public function handle()
    {
        $to = $this->option('to') ? [$this->option('to')] : ContactController::demoRecipients();

        try {
            Mail::to($to)->send(new DemoMail([
                'is_test' => true,
                'name' => 'Test',
                'surname' => 'Kullanıcı',
                'email' => 'test@example.com',
                'phone' => '+90 555 000 00 00',
                'msg' => "Bu bir test mailidir.\nDemo talep formu mail ayarlarını kontrol etmek için gönderildi.",
                'lang' => 'Türkçe',
                'page' => config('app.url'),
                'date' => now()->timezone('Europe/Istanbul')->format('d.m.Y H:i'),
            ]));
        } catch (\Throwable $e) {
            $this->error('Mail gönderilemedi: ' . $e->getMessage());
            return 1;
        }

        $this->info('Test maili gönderildi: ' . implode(', ', $to));
        return 0;
    }
}
