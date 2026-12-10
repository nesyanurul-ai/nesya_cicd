<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class ValidTurnstileToken implements ValidationRule
{
    /**
     * Validate a token with Cloudflare's server-side verification endpoint.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! config('services.turnstile.enabled', true)) {
            return;
        }

        $secret = config('services.turnstile.secret');
        if (! is_string($secret) || $secret === '') {
            $fail('CAPTCHA belum dikonfigurasi di server.');
            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => (string) $value,
                    'remoteip' => request()->ip(),
                ]);

            if (! $response->successful() || $response->json('success') !== true) {
                $fail('Verifikasi CAPTCHA gagal. Silakan coba lagi.');
            }
        } catch (\Throwable $exception) {
            report($exception);
            $fail('Verifikasi CAPTCHA tidak dapat dilakukan. Silakan coba lagi.');
        }
    }
}
