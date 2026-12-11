<?php

namespace App\Http\Controllers\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\PengajuanVerifikasi;
use App\Services\Koperasi\AuditService;
use App\Support\Koperasi\BankPencairan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        return view('koperasi.profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if ($request->filled('nama_bank')) {
            $request->merge(['nama_bank' => BankPencairan::normalize($request->input('nama_bank'))]);
        }

        $request->validate([
            'no_hp' => 'required|numeric|digits_between:9,15',
            'nama_bank' => ['nullable', 'string', 'max:100', 'required_with:no_rekening', function ($attribute, $value, $fail) {
                if ($value && !BankPencairan::isValidBank($value)) {
                    $fail('Nama bank harus dipilih dari daftar bank yang tersedia.');
                }
            }],
            'no_rekening' => 'nullable|numeric|digits_between:8,20|required_with:nama_bank',
            'alamat' => 'required|string|min:10|max:500',
        ]);

        $newBank = $request->nama_bank ? BankPencairan::normalize($request->nama_bank) : null;
        $newRek = $request->no_rekening ? preg_replace('/\D+/', '', (string) $request->no_rekening) : null;
        $bankChanged = ($newBank !== $user->nama_bank) || ($newRek !== $user->no_rekening);

        if ($bankChanged && !Hash::check((string) $request->input('current_password', ''), (string) $user->password)) {
            return redirect()->back()->withInput()->withErrors([
                'current_password' => 'Konfirmasi password saat ini diperlukan untuk mengubah rekening pencairan.',
            ]);
        }

        $beforeMask = $user->no_rekening ? str_repeat('*', max(0, strlen($user->no_rekening) - 4)) . substr($user->no_rekening, -4) : null;
        $afterMask = $newRek ? str_repeat('*', max(0, strlen($newRek) - 4)) . substr($newRek, -4) : null;

        $user->update([
            'no_hp' => $request->no_hp,
            'nama_bank' => $newBank,
            'no_rekening' => $newRek,
            'alamat' => $request->alamat,
        ]);

        if ($bankChanged) {
            AuditService::catat(
                'ubah_rekening_profil',
                $user,
                ['nama_bank' => $user->getOriginal('nama_bank'), 'no_rekening' => $beforeMask],
                ['nama_bank' => $newBank, 'no_rekening' => $afterMask],
                'User #' . $user->id . ' memperbarui rekening pencairan.'
            );
        }

        return redirect()->back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function storeVerifikasi(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'jenis' => ['required', 'in:' . implode(',', [PengajuanVerifikasi::JENIS_IDENTITAS, PengajuanVerifikasi::JENIS_PEMBAYARAN])],
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $sudahMenunggu = $user->verifikasiPengajuan()
            ->where('jenis', $data['jenis'])
            ->where('status', PengajuanVerifikasi::STATUS_MENUNGGU)
            ->exists();

        if ($sudahMenunggu) {
            return redirect()->back()->with('error', 'Masih ada pengajuan verifikasi ' . $data['jenis'] . ' yang menunggu diproses admin.');
        }

        $file = $request->file('bukti');
        $path = $file->store('verifikasi', 'local');
        $namaAsli = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $file->getClientOriginalName());

        $verifikasi = $user->verifikasiPengajuan()->create([
            'jenis' => $data['jenis'],
            'file_path' => $path,
            'nama_file_asli' => $namaAsli,
            'keterangan' => $data['keterangan'] ?? null,
            'status' => PengajuanVerifikasi::STATUS_MENUNGGU,
        ]);

        AuditService::catat('pengajuan_verifikasi_anggota', $verifikasi, null, $verifikasi->toArray(), 'Anggota mengajukan verifikasi ' . $verifikasi->jenis . ' #' . $verifikasi->id . '.');

        return redirect()->back()->with('success', 'Pengajuan verifikasi ' . $verifikasi->jenis . ' berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function updateAvatar(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
