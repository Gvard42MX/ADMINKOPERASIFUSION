@extends('koperasi.layouts.app')

@section('title', 'SOY YPIK PAM JAYA - Simpanan Saya')

@section('koperasi_content')
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-sm flex items-center gap-4 mb-6">
        <div class="w-12 h-12 rounded-xl bg-[#2563EB] text-white flex items-center justify-center shadow-md shadow-blue-600/25 shrink-0">
            <i data-lucide="wallet" class="w-6 h-6 text-white" stroke="white"></i>
        </div>
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0F172A] tracking-tight">Simpanan Saya</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                Ajukan setoran simpanan dengan akun Anda sendiri. Saldo bertambah setelah admin koperasi memverifikasi bukti transfer.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form setoran --}}
        <div class="lg:col-span-1 bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-sm">
            <h2 class="text-sm font-extrabold text-[#0F172A] mb-1">Ajukan Setoran</h2>
            <p class="text-[11px] text-[#64748B] mb-4">
                @if($anggota)
                    No. anggota: <span class="font-bold text-[#0F172A]">{{ $anggota->id_anggota }}</span> &middot;
                    Status: <span class="font-bold text-amber-700">{{ $anggota->isAnggota() ? 'Anggota' : 'Umum' }}</span>
                @else
                    Nomor anggota dibuat otomatis saat setoran pertama dikirim.
                @endif
            </p>

            @if($errors->any())
                <div class="mb-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            @permission('koperasi_simpanan_saya.write')
            <form method="POST" action="{{ route('koperasi.simpanan-saya.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Jenis Simpanan</label>
                    <select name="jenis_simpanan" required class="w-full px-3 py-2 border border-[#E2E8F0] rounded-xl text-xs bg-white">
                        @foreach(['Pokok', 'Wajib', 'Sukarela'] as $jenis)
                            <option value="{{ $jenis }}" @selected(old('jenis_simpanan') === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Nominal (Rp)</label>
                    <input type="text" inputmode="numeric" name="nominal" value="{{ old('nominal') }}" required placeholder="mis. 100000"
                        class="w-full px-3 py-2 border border-[#E2E8F0] rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Tanggal Transfer</label>
                    <input type="date" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required
                        class="w-full px-3 py-2 border border-[#E2E8F0] rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Bukti Transfer (JPG, PNG, PDF; maks. 5 MB)</label>
                    <input type="file" name="bukti_transfer" required accept=".jpg,.jpeg,.png,.webp,.pdf"
                        class="w-full text-xs border border-[#E2E8F0] rounded-xl p-2 bg-white">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Keterangan (opsional)</label>
                    <textarea name="keterangan" rows="2" maxlength="1000" class="w-full px-3 py-2 border border-[#E2E8F0] rounded-xl text-xs">{{ old('keterangan') }}</textarea>
                </div>
                <button type="submit" class="w-full px-4 py-2.5 bg-[#2563EB] hover:bg-[#1D4ED8] text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/25">
                    Kirim Setoran
                </button>
            </form>
            @endpermission
        </div>

        {{-- Riwayat --}}
        <div class="lg:col-span-2 bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-sm">
            <h2 class="text-sm font-extrabold text-[#0F172A] mb-3">Riwayat Setoran Saya</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[11px] uppercase text-[#64748B] border-b border-[#E2E8F0]">
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Jenis</th>
                            <th class="py-2 px-3">Nominal</th>
                            <th class="py-2 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $tx)
                            <tr class="border-b border-[#F1F5F9] text-xs">
                                <td class="py-3 px-3 text-[#64748B]">{{ optional($tx->tanggal_transaksi)->format('d M Y') }}</td>
                                <td class="py-3 px-3 font-semibold text-[#0F172A]">{{ $tx->jenis_simpanan }}</td>
                                <td class="py-3 px-3 font-bold text-[#0F172A]">Rp {{ number_format((int) $tx->nominal, 0, ',', '.') }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold {{ $tx->status === 'Menunggu' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $tx->status === 'Menunggu' ? 'Menunggu verifikasi' : $tx->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-xs text-[#64748B]">Belum ada setoran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
