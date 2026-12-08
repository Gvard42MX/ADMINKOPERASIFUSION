<?php

namespace App\Services\Koperasi;

use App\Mail\Koperasi\OtpMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class OtpDeliveryService
{
    public static function send(string $email, string $otp, string $type = 'register'): void
    {
        $mailable = new OtpMail($otp, $type);

        // In testing or non-SMTP mailers (array/log/Mail::fake), use standard Mail::to directly.
        if (app()->runningUnitTests() || config('mail.default') !== 'smtp') {
            Mail::to($email)->send($mailable);
            return;
        }

        try {
            Mail::to($email)->send($mailable);
            return;
        } catch (\Throwable $primaryException) {
            $host = (string) config('mail.mailers.smtp.host');
            $port = (int) config('mail.mailers.smtp.port', 587);
            $isTransportError = $primaryException instanceof TransportExceptionInterface
                || str_contains(strtolower($primaryException->getMessage()), 'connection')
                || str_contains(strtolower($primaryException->getMessage()), 'timed out')
                || str_contains(strtolower($primaryException->getMessage()), 'ssl');

            // If primary SMTP on port 465 (SSL) fails due to network/port/SSL, retry via port 587 (STARTTLS).
            if ($isTransportError && $host !== '' && $host !== 'mailpit' && $port === 465) {
                Log::warning('Primary SMTP port 465 failed for OTP, retrying via port 587 TLS', [
                    'email' => $email,
                    'host' => $host,
                    'error' => $primaryException->getMessage(),
                ]);

                try {
                    $fallbackMailer = Mail::build([
                        'transport' => 'smtp',
                        'host' => $host,
                        'port' => 587,
                        'encryption' => 'tls',
                        'username' => config('mail.mailers.smtp.username'),
                        'password' => config('mail.mailers.smtp.password'),
                        'timeout' => min((int) config('mail.mailers.smtp.timeout', 15), 15),
                        'local_domain' => config('mail.mailers.smtp.local_domain'),
                    ]);

                    $fromAddress = (string) config('mail.from.address');
                    $fromName = (string) config('mail.from.name');
                    if ($fromAddress !== '') {
                        $mailable->from($fromAddress, $fromName !== '' ? $fromName : null);
                    }

                    $fallbackMailer->to($email)->send($mailable);
                    return;
                } catch (\Throwable $fallbackException) {
                    Log::error('Fallback SMTP port 587 also failed for OTP', [
                        'email' => $email,
                        'host' => $host,
                        'error' => $fallbackException->getMessage(),
                    ]);

                    throw $fallbackException;
                }
            }

            throw $primaryException;
        }
    }

    public static function userFacingErrorMessage(\Throwable $e, string $baseMessage): string
    {
        if (!config('app.debug')) {
            return $baseMessage;
        }

        $detail = preg_replace('/\s+/', ' ', trim($e->getMessage()));
        $password = (string) config('mail.mailers.smtp.password');
        if ($password !== '') {
            $detail = str_replace($password, '***', $detail);
        }

        if ($detail === '') {
            return $baseMessage;
        }

        if (strlen($detail) > 180) {
            $detail = substr($detail, 0, 177) . '...';
        }

        return $baseMessage . ' (Detail: ' . $detail . ')';
    }
}
