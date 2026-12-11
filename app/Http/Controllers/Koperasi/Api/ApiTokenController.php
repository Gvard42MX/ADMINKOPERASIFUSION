<?php

namespace App\Http\Controllers\Koperasi\Api;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\ApiAccessToken;
use App\Models\User;
use App\Support\DefaultPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ApiTokenController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'name' => ['nullable', 'string', 'max:100'],
        ]);

        $email = strtolower(trim((string) $data['email']));
        $user = User::where('email', $email)->first();

        if (!$user) {
            Hash::check($data['password'], '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
        }

        if (!$user || !$user->email_verified_at || !Hash::check($data['password'], $user->password)) {
            Log::channel('security')->warning('auth.api_token_failed', [
                'email' => $email,
                'ip' => $request->ip(),
            ]);
            return response()->json(['message' => 'Kredensial tidak valid.'], 422);
        }

        if (DefaultPassword::blocksLogin($data['password'])) {
            return response()->json(['message' => 'Password bawaan harus diganti dulu lewat Lupa Password.'], 422);
        }

        // Batasi maksimal 5 token aktif per user (hapus yang paling lama jika melebihi)
        $activeIds = ApiAccessToken::where('user_id', $user->id)
            ->orderByDesc('id')
            ->pluck('id');
        if ($activeIds->count() >= 5) {
            ApiAccessToken::whereIn('id', $activeIds->slice(4))->delete();
        }

        $plain = Str::random(64);

        $token = ApiAccessToken::create([
            'user_id' => $user->id,
            'name' => $data['name'] ?? 'frontend',
            'token_hash' => hash('sha256', $plain),
            'expires_at' => now()->addDays(30),
        ]);

        return response()->json([
            'data' => [
                'token' => $plain,
                'token_type' => 'Bearer',
                'expires_at' => $token->expires_at->toIso8601String(),
            ],
        ], 201);
    }

    public function destroyCurrent(Request $request)
    {
        $bearer = $request->bearerToken();
        if ($bearer) {
            ApiAccessToken::where('token_hash', hash('sha256', $bearer))->delete();
        }

        return response()->json(['message' => 'Token berhasil dicabut.']);
    }
}
