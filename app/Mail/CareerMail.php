<?php

namespace App\Mail;

use App\Support\CvFiles;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Kariyer sayfasından gelen iş başvurusunu İK ekibine CV ekli olarak iletir.
 * Yanıtla (Reply-To) adresi adayın e-postasıdır.
 */
class CareerMail extends Mailable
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

        $cvPath = CvFiles::path($v['attach'] ?? null);
        $v['cv_attached'] = (bool) $cvPath;

        $subject = 'Yeni İş Başvurusu – ' . ($fullName !== '' ? $fullName : 'Web Sitesi');
        if (!empty($v['job_title'])) {
            $subject .= ' (' . $v['job_title'] . ')';
        }
        if (!empty($v['is_test'])) {
            $subject = '[TEST] ' . $subject;
        }

        $mail = $this->subject($subject)
            ->view('frontend.email.career')
            ->text('frontend.email.career_text')
            ->with('v', $v);

        if ($cvPath) {
            $mail->attach($cvPath, [
                'as' => CvFiles::downloadName($fullName, $cvPath),
                'mime' => CvFiles::mime($cvPath),
            ]);
        }

        if (!empty($v['email']) && filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
            $mail->replyTo($v['email'], $fullName !== '' ? $fullName : null);
        }

        return $mail;
    }
}
