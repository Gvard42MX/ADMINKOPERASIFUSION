<?php

namespace App\Http\Middleware\Koperasi;

use App\Models\Koperasi\ApiAccessToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenAuthentication
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();
        if (!$plainToken) {
            return response()->json(['message' => 'Bearer token diperlukan.'], 401);
        }

        $token = ApiAccessToken::with('user')->where('token_hash', hash('sha256', $plainToken))->first();
        if (!$token || ($token->expires_at && $token->expires_at->isPast()) || !$token->user || !$token->user->email_verified_at) {
            return response()->json(['message' => 'Token tidak valid atau kedaluwarsa.'], 401);
        }

        $token->forceFill(['last_used_at' => now()])->save();
        $request->setUserResolver(fn () => $token->user);
        Auth::setUser($token->user);

        return $next($request);
    }
}
