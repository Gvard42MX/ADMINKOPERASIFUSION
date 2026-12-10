<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Session\Middleware\AuthenticateSession as Middleware;

/**
 * Mengakhiri sesi begitu password user berubah.
 *
 * Hash password di sesi ditandai dengan pemiliknya, sehingga hanya dibandingkan
 * dengan user yang sama (bukan sisa user sebelumnya di sesi yang sama).
 */
class AuthenticateSession extends Middleware
{
    private const OWNER_KEY = 'password_hash_owner';

    public function handle($request, \Closure $next)
    {
        $user = $request->user();

        if ($user && $request->hasSession() && $request->session()->get(self::OWNER_KEY) !== (string) $user->getAuthIdentifier()) {
            $request->session()->forget('password_hash_' . $this->auth->getDefaultDriver());
        }

        return parent::handle($request, $next);
    }

    protected function storePasswordHashInSession($request)
    {
        parent::storePasswordHashInSession($request);

        if ($request->user()) {
            $request->session()->put(self::OWNER_KEY, (string) $request->user()->getAuthIdentifier());
        }
    }

    protected function redirectTo(Request $request)
    {
        return route('login');
    }
}
