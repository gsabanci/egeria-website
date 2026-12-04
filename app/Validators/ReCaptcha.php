<?php

namespace App\Validators;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class ReCaptcha
{
    public function validate($attribute, $value, $parameters, $validator)
    {
        $secret = config('app.google_recaptcha_secret');

        if (!$secret) {
            Log::warning('reCAPTCHA secret key not configured');
            return false;
        }

        if (empty($value)) {
            return false;
        }

        try {
            $client = new Client(['timeout' => 5]);
            $response = $client->post('https://www.google.com/recaptcha/api/siteverify',
                [
                    'form_params' =>
                        [
                            'secret' => $secret,
                            'response' => $value,
                            'remoteip' => request()->ip()
                        ]
                ]
            );

            $body = json_decode((string)$response->getBody());
        } catch (\Throwable $e) {
            // Google'a ulaşılamazsa site hata vermek yerine doğrulamayı başarısız sayar
            Log::error('reCAPTCHA request failed: ' . $e->getMessage());
            return false;
        }

        $success = (bool) ($body->success ?? false);

        if (!$success) {
            Log::info('reCAPTCHA validation failed', [
                'error_codes' => $body->{'error-codes'} ?? [],
            ]);
        }

        return $success;
    }
}
