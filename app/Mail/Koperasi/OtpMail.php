<?php

namespace App\Mail\Koperasi;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $type;

    public function __construct(string $otp, string $type)
    {
        $this->otp = $otp;
        $this->type = $type;
    }

    public function build()
    {
        return $this->subject(
            $this->type === 'register'
                ? 'Kode OTP Verifikasi Email - SOY YPIK PAM JAYA'
                : 'Kode OTP Reset Password - SOY YPIK PAM JAYA'
        )
        ->view('emails.koperasi.otp')
        ->with([
            'otp' => $this->otp,
            'type' => $this->type,
        ]);
    }
}
