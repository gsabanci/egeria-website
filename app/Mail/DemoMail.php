<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Web sitesindeki "Demo Talep Et" formundan gelen başvuruyu satış ekibine iletir.
 * Yanıtla (Reply-To) adresi müşterinin e-postasıdır; satış ekibi maile doğrudan yanıt verebilir.
 */
class DemoMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $variables;

    public function __construct(array $variables)
    {
        $this->variables = $variables;
    }

    public function build()
    {
        $v = $this->variables;
        $fullName = trim(($v['name'] ?? '') . ' ' . ($v['surname'] ?? ''));

        $subject = 'Yeni Demo Talebi – ' . ($fullName !== '' ? $fullName : 'Web Sitesi');
        if (!empty($v['is_test'])) {
            $subject = '[TEST] ' . $subject;
        }

        $mail = $this->subject($subject)
            ->view('frontend.email.demo')
            ->text('frontend.email.demo_text')
            ->with('v', $v);

        if (!empty($v['email']) && filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
            $mail->replyTo($v['email'], $fullName !== '' ? $fullName : null);
        }

        return $mail;
    }
}
