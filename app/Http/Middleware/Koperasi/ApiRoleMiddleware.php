<?php

namespace App\Http\Middleware\Koperasi;

use App\Enums\User\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiRoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !$user->email_verified_at) {
            return response()->json(['message' => 'Token tidak valid atau akun belum terverifikasi.'], 401);
        }

        $mappedRole = match ($user->role) {
            UserRole::IT_SUPPORT->value,
            UserRole::SYSTEM_MANAGEMENT->value,
            UserRole::ADMIN_KOPERASI->value => 'admin',
            UserRole::ADMIN_PELUNASAN->value => 'admin_pelunasan',
            UserRole::PENGAWAS_KOPERASI->value => 'pengawas',
            UserRole::ANGGOTA_KOPERASI->value => 'customer',
            default => null,
        };

        if ($mappedRole === null || ($roles && !in_array($mappedRole, $roles, true))) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        return $next($request);
    }
}
