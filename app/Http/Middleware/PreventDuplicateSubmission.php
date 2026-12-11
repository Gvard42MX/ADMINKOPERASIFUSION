<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menolak pengiriman ulang permintaan keuangan yang identik dalam jendela waktu singkat
 * (klik ganda, tombol "kirim ulang" browser, replay). Kunci = pengguna + rute + isi form + sidik file.
 * Permintaan yang gagal (validasi/eror) langsung melepas kunci sehingga boleh dikirim ulang.
 */
class PreventDuplicateSubmission
{
    public function handle(Request $request, Closure $next, int|string $detik = 10): Response
    {
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            return $next($request);
        }

        $key = 'duplicate-submission:' . hash('sha256', implode('|', [
            (string) ($request->user()?->getAuthIdentifier() ?? $request->ip()),
            $request->method(),
            $request->path(),
            json_encode($request->except(['_token', '_method'])),
            $this->sidikFile($request->allFiles()),
        ]));

        if (!Cache::add($key, 1, max(1, (int) $detik))) {
            $pesan = 'Permintaan yang sama baru saja dikirim dan sudah diproses. Periksa data terlebih dahulu sebelum mengirim ulang.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $pesan], 409);
            }

            return redirect()->back()->with('error', $pesan);
        }

        $response = $next($request);

        // Hanya flash yang dibuat oleh permintaan ini (bukan sisa permintaan sebelumnya).
        $flashBaru = $request->hasSession() ? (array) $request->session()->get('_flash.new', []) : [];
        $gagal = $response->getStatusCode() >= 400
            || array_intersect(['errors', 'error'], $flashBaru) !== [];

        if ($gagal) {
            Cache::forget($key);
        }

        return $response;
    }

    private function sidikFile(array $files): string
    {
        $sidik = [];
        array_walk_recursive($files, function ($file, $name) use (&$sidik) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $sidik[] = $name . ':' . (string) @hash_file('sha256', $file->getRealPath());
            }
        });

        return implode(',', $sidik);
    }
}
