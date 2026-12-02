@extends('koperasi.layouts.app')

@section('title', 'Surat Ketentuan Pinjaman')

@section('koperasi_content')
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-sm mb-6">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#2563EB] text-white flex items-center justify-center flex-shrink-0">
                <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0F172A]">Surat Ketentuan Pinjaman</h1>
                <p class="text-xs sm:text-sm text-[#64748B] mt-1">
                    Kelola dokumen resmi yayasan. Anggota wajib membaca dan menyetujui dokumen aktif sebelum mengajukan pinjaman.
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-5 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl mb-5 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl mb-5 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-sm mb-6">
        <h2 class="text-base font-extrabold text-[#0F172A] mb-4">Unggah Dokumen Baru</h2>
        <p class="text-xs text-[#64748B] mb-5">
            Isi surat ketentuan-pinjaman disiapkan oleh yayasan. Sistem hanya menyediakan pengelolaan dokumen, bukan membuat isi surat.
        </p>

        <form action="{{ route('koperasi.surat-ketentuan.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">Judul Dokumen*</label>
                <input type="text" name="judul" value="{{ old('judul') }}" required maxlength="255"
                    class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#2563EB]"
                    placeholder="Contoh: Surat Ketentuan Pinjaman Yayasan">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">Nomor Dokumen</label>
                <input type="text" name="nomor_dokumen" value="{{ old('nomor_dokumen') }}" maxlength="100"
                    class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#2563EB]">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">Versi</label>
                <input type="text" name="versi" value="{{ old('versi') }}" maxlength="50"
                    class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#2563EB]"
                    placeholder="Contoh: 1.0">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">File Resmi (PDF/Gambar, maks. 5MB)*</label>
                <input type="file" name="dokumen" accept=".pdf,.jpg,.jpeg,.png" required
                    class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-[#2563EB] file:text-white file:px-3 file:py-1.5 focus:outline-none focus:border-[#2563EB]">
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button type="submit"
                    class="px-4 py-2 text-xs font-bold text-white bg-[#2563EB] hover:bg-[#1D4ED8] rounded-xl inline-flex items-center gap-2">
                    <i data-lucide="upload" class="w-4 h-4"></i>
                    <span>Unggah dan Aktifkan</span>
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#E2E8F0]">
            <h2 class="text-base font-extrabold text-[#0F172A]">Daftar Dokumen</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[#64748B] uppercase tracking-wider text-[11px]">
                        <th class="text-left px-5 py-3 font-bold">Judul</th>
                        <th class="text-left px-5 py-3 font-bold">Versi</th>
                        <th class="text-left px-5 py-3 font-bold">Status</th>
                        <th class="text-left px-5 py-3 font-bold">Disetujui</th>
                        <th class="text-left px-5 py-3 font-bold">Diunggah</th>
                        <th class="text-right px-5 py-3 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($dokumen as $item)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="font-bold text-[#0F172A]">{{ $item->judul }}</div>
                                @if($item->nomor_dokumen)
                                    <div class="text-[#64748B] mt-0.5">{{ $item->nomor_dokumen }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-[#0F172A]">{{ $item->versi ?: '-' }}</td>
                            <td class="px-5 py-3">
                                @if($item->is_aktif)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-[#0F172A]">{{ $item->persetujuan_count }} anggota</td>
                            <td class="px-5 py-3 text-[#64748B]">
                                {{ $item->published_at?->format('d M Y H:i') ?: $item->created_at->format('d M Y H:i') }}
                                <div class="mt-0.5">{{ $item->uploader->nama_lengkap ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('koperasi.surat-ketentuan.unduh', $item) }}" target="_blank"
                                        class="px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-[#F8FAFC] font-bold">Lihat</a>

                                    @if(! $item->is_aktif)
                                        <form action="{{ route('koperasi.surat-ketentuan.aktifkan', $item) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 font-bold">Aktifkan</button>
                                        </form>
                                    @else
                                        <form action="{{ route('koperasi.surat-ketentuan.nonaktifkan', $item) }}" method="POST"
                                            onsubmit="return confirm('Nonaktifkan dokumen ini? Pengajuan pinjaman anggota akan ditunda.')">
                                            @csrf
                                            <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 font-bold">Nonaktifkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-[#64748B]">
                                Belum ada dokumen. Unggah surat ketentuan pinjaman resmi dari yayasan terlebih dahulu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
