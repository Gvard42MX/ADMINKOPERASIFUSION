<?php

namespace App\Http\Controllers\Auth;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Mail\Koperasi\OtpMail;
use App\Models\Koperasi\AnggotaKoperasi;
use App\Models\Koperasi\OtpVerification;
use App\Models\User;
use App\Services\Koperasi\AuditService;
use App\Services\Koperasi\CaptchaService;
use App\Services\Koperasi\OtpDeliveryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $emailInput = strtolower(trim((string) $request->input('email')));
        $nikInput = trim((string) $request->input('nik'));

        $pendingUser = User::where('email', $emailInput)
            ->where('nik', $nikInput)
            ->whereNull('email_verified_at')
            ->where('role', UserRole::ANGGOTA_KOPERASI->value)
            ->first();

        $request->validate([
            'nama_lengkap' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'nik' => ['required', 'numeric', 'digits:16', Rule::unique('users', 'nik')->ignore($pendingUser?->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pendingUser?->id)],
            'alamat' => 'required|string|min:10|max:500',
            'no_hp' => 'required|numeric|digits_between:9,15',
            'password' => ['required', 'string', 'min:8', Rule::notIn(\App\Support\DefaultPassword::all())],
            'captcha' => 'required|string',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.numeric' => 'NIK hanya boleh berisi angka.',
            'nik.digits' => 'NIK harus tepat berisi 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar di sistem.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'alamat.required' => 'Alamat rumah wajib diisi.',
            'alamat.min' => 'Mohon masukkan alamat rumah Anda dengan lebih lengkap (minimal 10 karakter).',
            'no_hp.required' => 'Nomor handphone wajib diisi.',
            'no_hp.numeric' => 'Nomor handphone harus berupa angka.',
            'no_hp.digits_between' => 'Nomor handphone harus terdiri dari 9 sampai 15 digit.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.not_in' => 'Kata sandi ini terlalu umum, pilih yang lain.',
            'password.min' => 'Kata sandi minimal harus 8 karakter.',
            'captcha.required' => 'Kode captcha verifikasi wajib diisi.',
        ]);

        if (!CaptchaService::validate($request->input('captcha'))) {
            return back()
                ->withErrors(['captcha' => 'Kode captcha tidak cocok atau telah kedaluwarsa. Silakan coba lagi.'])
                ->withInput($request->except('password', 'captcha'));
        }

        $email = $emailInput;
        $otp = (string) random_int(100000, 999999);

        try {
            $user = DB::transaction(function () use ($request, $email, $nikInput, $otp, $pendingUser) {
                $payload = [
                    'name' => trim((string) $request->input('nama_lengkap')),
                    'nama_lengkap' => trim((string) $request->input('nama_lengkap')),
                    'nik' => $nikInput,
                    'email' => $email,
                    'alamat' => trim((string) $request->input('alamat')),
                    'no_hp' => trim((string) $request->input('no_hp')),
                    'password' => Hash::make((string) $request->input('password')),
                    'email_verified_at' => null,
                    'role' => UserRole::ANGGOTA_KOPERASI->value,
                ];

                if ($pendingUser) {
                    $pendingUser->update($payload);
                    $user = $pendingUser->fresh();
                } else {
                    $user = User::create($payload);
                }

                OtpVerification::where('email', $user->email)
                    ->where('type', 'register')
                    ->delete();

                OtpVerification::create([
                    'email' => $user->email,
                    'code' => Hash::make($otp),
                    'type' => 'register',
                    'expires_at' => now()->addMinutes(5),
                    'attempts' => 0,
                ]);

                OtpDeliveryService::send($user->email, $otp, 'register');

                return $user;
            });
        } catch (\Throwable $e) {
            Log::error('OTP mail failed during registration', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->except('password', 'captcha'))
                ->withErrors([
                    'email' => OtpDeliveryService::userFacingErrorMessage(
                        $e,
                        'Gagal mengirim kode OTP ke email. Pastikan konfigurasi SMTP email server sudah benar atau hubungi administrator.'
                    ),
                ]);
        }

        session([
            'register_email' => $user->email,
            'register_otp_sent_at' => now(),
        ]);

        return redirect()
            ->route('register.verify')
            ->with('success', 'Registrasi berhasil. Kode OTP telah dikirim ke email Anda.');
    }

    public function showRegisterOtp()
    {
        $email = session('register_email');
        if (!$email) {
            return redirect()->route('register')->with('error', 'Silakan lakukan registrasi terlebih dahulu.');
        }

        return view('auth.verify-otp', compact('email'));
    }

    public function verifyRegisterOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit.',
        ]);

        $email = session('register_email');
        if (!$email) {
            return redirect()->route('register')->with('error', 'Sesi registrasi sudah berakhir. Silakan registrasi kembali.');
        }

        $verification = OtpVerification::where('email', $email)
            ->where('type', 'register')
            ->first();

        if (!$verification) {
            return back()->withErrors(['otp' => 'Kode OTP tidak ditemukan. Silakan kirim ulang OTP.']);
        }

        if ($verification->attempts >= 5) {
            $verification->delete();
            return back()->withErrors(['otp' => 'Terlalu banyak percobaan salah. Silakan kirim ulang OTP.']);
        }

        if ($verification->expires_at->isPast()) {
            $verification->delete();
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang OTP.']);
        }

        if (!Hash::check((string) $request->input('otp'), $verification->code)) {
            $incremented = OtpVerification::whereKey($verification->id)
                ->where('attempts', '<', 5)
                ->increment('attempts');

            if ($incremented === 0) {
                $verification->delete();
                return back()->withErrors(['otp' => 'Terlalu banyak percobaan salah. Silakan kirim ulang OTP.']);
            }

            return back()->withErrors(['otp' => 'Kode OTP yang Anda masukkan salah.']);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('register')->with('error', 'Akun tidak ditemukan. Silakan registrasi kembali.');
        }

        $menungguPenautan = false;

        DB::transaction(function () use ($user, $verification, &$menungguPenautan) {
            $user->update(['email_verified_at' => now()]);

            if ($user->role === UserRole::ANGGOTA_KOPERASI->value && !$user->anggota) {
                // OTP hanya membuktikan kepemilikan email, bukan kepemilikan NIK. Bila NIK sudah
                // tercatat pada data anggota, akun TIDAK ditautkan otomatis (mencegah pengambilalihan
                // data anggota lain). Penautan dilakukan saat admin menyetujui verifikasi identitas.
                $nikSudahTercatat = $user->nik
                    && AnggotaKoperasi::where('nik', $user->nik)->exists();

                if ($nikSudahTercatat) {
                    $menungguPenautan = true;
                } else {
                    $lastAnggota = AnggotaKoperasi::whereNotNull('id_anggota')
                        ->where('id_anggota', 'like', 'AGT-%')
                        ->pluck('id_anggota')
                        ->map(fn ($id) => (int) str_replace('AGT-', '', $id))
                        ->max();

                    $nextNumber = ($lastAnggota ?? 0) + 1;
                    $idAnggota = 'AGT-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

                    AnggotaKoperasi::create([
                        'user_id' => $user->id,
                        'id_anggota' => $idAnggota,
                        // Pendaftar mandiri berstatus Umum sampai diverifikasi admin koperasi.
                        'jenis_keanggotaan' => AnggotaKoperasi::JENIS_UMUM,
                        'nama' => $user->nama_lengkap,
                        'nik' => $user->nik,
                        'no_hp' => $user->no_hp,
                        'tanggal_join' => now()->toDateString(),
                        'simpanan_pokok' => 0,
                        'simpanan_wajib' => 0,
                        'simpanan_sukarela' => 0,
                        'total_saldo' => 0,
                    ]);
                }
            }

            $verification->delete();
        });

        AuditService::catat(
            $menungguPenautan ? 'registrasi_anggota_menunggu_penautan' : 'registrasi_anggota',
            $user,
            null,
            ['email' => $user->email],
            $menungguPenautan
                ? 'Anggota koperasi memverifikasi email. NIK sudah tercatat pada data anggota; penautan menunggu verifikasi identitas oleh admin.'
                : 'Anggota koperasi memverifikasi email dan mengaktifkan akun.'
        );

        session()->forget(['register_email', 'register_otp_sent_at']);

        return redirect()
            ->route('login')
            ->with('success', $menungguPenautan
                ? 'Email berhasil diverifikasi. NIK Anda sudah tercatat sebagai anggota koperasi: setelah login, unggah KTP melalui menu Profil > Verifikasi Identitas agar admin dapat menautkan data keanggotaan ke akun Anda.'
                : 'Email berhasil diverifikasi. Silakan login dengan akun Anda.');
    }

    public function resendRegisterOtp(Request $request)
    {
        $email = session('register_email');

        if ($request->filled('email_token')) {
            try {
                $decrypted = decrypt($request->input('email_token'));
                if (filter_var($decrypted, FILTER_VALIDATE_EMAIL)) {
                    $email = $decrypted;
                }
            } catch (\Throwable $e) {
                $email = session('register_email');
            }
        }

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->route('register')->with('error', 'Sesi registrasi sudah berakhir. Silakan registrasi kembali.');
        }

        $emailKey = 'register-otp-resend:' . strtolower(trim($email));
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($emailKey, 1)) {
            return back()->with('error', 'Kode OTP baru saja dikirim. Tunggu 60 detik sebelum meminta ulang.');
        }

        // Carbon 3: diffInSeconds() bertanda (signed), jadi hitung dari waktu kirim ke sekarang.
        $lastSentAt = session('register_otp_sent_at');
        if ($lastSentAt && \Illuminate\Support\Carbon::parse($lastSentAt)->addSeconds(60)->isFuture()) {
            return back()->with('error', 'Kode OTP baru saja dikirim. Tunggu 60 detik sebelum meminta ulang.');
        }

        \Illuminate\Support\Facades\RateLimiter::hit($emailKey, 60);

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('register')->with('error', 'Akun tidak ditemukan. Silakan registrasi kembali.');
        }

        if ($user->email_verified_at) {
            session()->forget('register_email');
            return redirect()->route('login')->with('success', 'Email sudah diverifikasi. Silakan login dengan akun Anda.');
        }

        $otp = (string) random_int(100000, 999999);

        try {
            DB::transaction(function () use ($email, $otp) {
                OtpVerification::where('email', $email)->where('type', 'register')->delete();
                OtpVerification::create([
                    'email' => $email,
                    'code' => Hash::make($otp),
                    'type' => 'register',
                    'expires_at' => now()->addMinutes(5),
                    'attempts' => 0,
                ]);

                OtpDeliveryService::send($email, $otp, 'register');
            });
        } catch (\Throwable $e) {
            Log::error('OTP mail resend failed during registration', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                OtpDeliveryService::userFacingErrorMessage(
                    $e,
                    'Gagal mengirim ulang kode OTP. Pastikan konfigurasi SMTP email server sudah benar.'
                )
            );
        }

        session([
            'register_email' => $email,
            'register_otp_sent_at' => now(),
        ]);

        return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
    }
}
