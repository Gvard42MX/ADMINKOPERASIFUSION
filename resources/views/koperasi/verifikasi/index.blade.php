@extends('koperasi.layouts.app')

@section('title', 'Verifikasi Anggota')

@section('koperasi_content')
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-sm mb-6">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#2563EB] text-white flex items-center justify-center flex-shrink-0">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0F172A]">Verifikasi Anggota</h1>
                <p class="text-xs sm:text-sm text-[#64748B] mt-1">
                    Tinjau pengajuan verifikasi identitas, pembayaran, dan setoran simpanan anggota. Setoran baru menambah saldo setelah disetujui. Pembayaran mengikuti data yang sudah ada: bukti dan keterangan, tanpa nominal atau rekening baru.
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
        <form method="GET" action="{{ route('koperasi.verifikasi.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">Status</label>
                <select name="status" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua status</option>
                    @foreach(['Menunggu', 'Disetujui', 'Ditolak'] as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">Jenis</label>
                <select name="jenis" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua jenis</option>
                    @foreach(['Identitas', 'Pembayaran', 'Setoran'] as $jenis)
                        <option value="{{ $jenis }}" {{ request('jenis') === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 text-xs font-bold text-white bg-[#2563EB] hover:bg-[#1D4ED8] rounded-xl">Filter</button>
                <a href="{{ route('koperasi.verifikasi.index') }}" class="px-4 py-2.5 text-xs font-bold text-[#475569] bg-white border border-[#E2E8F0] hover:bg-[#F8FAFC] rounded-xl">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <h2 class="text-base font-extrabold text-[#0F172A]">Daftar Pengajuan</h2>
            <span class="text-xs font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-full">{{ $jumlahMenunggu }} menunggu</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[#64748B] uppercase tracking-wider text-[11px]">
                        <th class="text-left px-5 py-3 font-bold">Anggota</th>
                        <th class="text-left px-5 py-3 font-bold">Jenis</th>
                        <th class="text-left px-5 py-3 font-bold">Tanggal</th>
                        <th class="text-left px-5 py-3 font-bold">Status</th>
                        <th class="text-right px-5 py-3 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($pengajuan as $item)
                        <tr
                            data-id="{{ $item->id }}"
                            data-jenis="{{ $item->jenis }}"
                            data-nama="{{ e($item->user->nama_lengkap ?? '-') }}"
                            data-tanggal="{{ $item->created_at->format('d M Y H:i') }}"
                            data-keterangan="{{ e($item->keterangan ?: '-') }}"
                            data-status="{{ $item->status }}"
                            data-catatan="{{ e($item->catatan_admin ?: '') }}"
                            data-file="{{ $item->fileUrl() }}"
                            data-mime="{{ $item->file_path ? pathinfo($item->file_path, PATHINFO_EXTENSION) : '' }}"
                        >
                            <td class="px-5 py-3">
                                <div class="font-bold text-[#0F172A]">{{ $item->user->nama_lengkap ?? '-' }}</div>
                                <div class="text-[#64748B] mt-0.5">{{ $item->user->email ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3 text-[#0F172A]">
                                {{ $item->jenis }}
                                @if($item->transaksiSimpanan)
                                    <div class="text-[#64748B] mt-0.5">{{ $item->transaksiSimpanan->jenis_simpanan }} &middot; Rp{{ number_format((int) $item->transaksiSimpanan->nominal, 0, ',', '.') }}</div>
                                @elseif($item->pinjaman)
                                    <div class="text-[#64748B] mt-0.5">Pinjaman #{{ $item->pinjaman->id }}</div>
                                @elseif(isset($calonPenautan[$item->id]))
                                    <div class="text-amber-700 mt-0.5">Jika disetujui, akun ditautkan ke anggota {{ $calonPenautan[$item->id]->id_anggota ?? ('#' . $calonPenautan[$item->id]->id) }} ({{ $calonPenautan[$item->id]->nama }}). Cocokkan dengan KTP.</div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-[#64748B]">{{ $item->created_at->format('d M Y H:i') }}</td>
                            <td class="px-5 py-3">
                                @if($item->status === 'Menunggu')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Menunggu</span>
                                @elseif($item->status === 'Disetujui')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                                @endif
                                @if($item->reviewer)
                                    <div class="text-[#94A3B8] mt-1">oleh {{ $item->reviewer->nama_lengkap }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">
                                <button type="button" onclick="openVerifikasiModal(this)"
                                    class="px-3 py-1.5 rounded-lg bg-[#2563EB] text-white hover:bg-[#1D4ED8] font-bold">Lihat / Proses</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-[#64748B]">Belum ada pengajuan verifikasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-[#E2E8F0]">
            {{ $pengajuan->links() }}
        </div>
    </div>

    <div id="verifikasiModal" class="fixed inset-0 z-[99] hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl max-w-3xl w-full max-h-[92vh] overflow-y-auto p-6 shadow-2xl space-y-5">
            <div class="flex items-start justify-between pb-3 border-b border-[#E2E8F0]">
                <div>
                    <h3 class="text-base font-extrabold text-[#0F172A]" id="verifikasiTitle">Detail Pengajuan</h3>
                    <p class="text-xs text-[#64748B] mt-1" id="verifikasiSubtitle">-</p>
                </div>
                <button type="button" onclick="closeVerifikasiModal()" class="text-[#64748B] hover:text-[#0F172A] p-1 rounded-lg hover:bg-[#F8FAFC]">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">Keterangan Anggota</label>
                    <div id="verifikasiKeterangan" class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-xs whitespace-pre-wrap break-words">-</div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">Status</label>
                    <div id="verifikasiStatus" class="text-sm font-bold text-[#0F172A]">-</div>
                    <a id="verifikasiFileLink" href="#" target="_blank" class="inline-block mt-3 px-3 py-2 rounded-lg bg-[#EFF6FF] border border-[#BFDBFE] text-[#1D4ED8] text-xs font-bold">Buka Bukti</a>
                </div>
            </div>

            <div id="verifikasiPreview" class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-3"></div>

            <div id="verifikasiActions" class="space-y-4 pt-3 border-t border-[#E2E8F0]">
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">Catatan Admin (wajib untuk penolakan)</label>
                    <textarea id="verifikasiCatatan" rows="3"
                        class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:border-[#2563EB] resize-none"></textarea>
                </div>

                <div class="flex flex-wrap gap-2">
                    <form id="formSetujui" method="POST">
                        @csrf
                        <input type="hidden" name="catatan_admin" id="catatanSetujui">
                        <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl">Setujui</button>
                    </form>

                    <form id="formTolak" method="POST">
                        @csrf
                        <input type="hidden" name="catatan_admin" id="catatanTolak">
                        <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl">Tolak</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const setujuiTemplate = '{{ route('koperasi.verifikasi.setujui', '__ID__') }}';
        const tolakTemplate = '{{ route('koperasi.verifikasi.tolak', '__ID__') }}';

        function openVerifikasiModal(button) {
            const row = button.closest('tr');
            if (!row) return;

            const id = row.dataset.id;
            const mime = (row.dataset.mime || '').toLowerCase();
            const file = row.dataset.file || '#';
            const status = row.dataset.status || '-';

            document.getElementById('verifikasiTitle').textContent = 'Verifikasi ' + row.dataset.jenis;
            document.getElementById('verifikasiSubtitle').textContent = row.dataset.nama + ' • ' + row.dataset.tanggal;
            document.getElementById('verifikasiKeterangan').textContent = row.dataset.keterangan;
            document.getElementById('verifikasiStatus').textContent = status;
            document.getElementById('verifikasiCatatan').value = row.dataset.catatan || '';

            const link = document.getElementById('verifikasiFileLink');
            const adaBerkas = Boolean(file) && file !== '#';
            link.href = adaBerkas ? file : '#';
            link.classList.toggle('hidden', !adaBerkas);

            const preview = document.getElementById('verifikasiPreview');
            preview.innerHTML = '';
            if (['jpg', 'jpeg', 'png', 'webp'].includes(mime)) {
                const img = document.createElement('img');
                img.src = file;
                img.alt = 'Bukti verifikasi';
                img.className = 'max-h-72 w-auto rounded-lg border border-[#E2E8F0] cursor-zoom-in';
                preview.appendChild(img);
            } else {
                preview.textContent = 'Buka berkas pada tautan di atas untuk melihat detail.';
            }

            const actions = document.getElementById('verifikasiActions');
            actions.classList.toggle('hidden', status !== 'Menunggu');

            document.getElementById('formSetujui').action = setujuiTemplate.replace('__ID__', id);
            document.getElementById('formTolak').action = tolakTemplate.replace('__ID__', id);

            const modal = document.getElementById('verifikasiModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeVerifikasiModal() {
            const modal = document.getElementById('verifikasiModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('formSetujui').addEventListener('submit', function () {
            document.getElementById('catatanSetujui').value = document.getElementById('verifikasiCatatan').value;
        });

        document.getElementById('formTolak').addEventListener('submit', function () {
            document.getElementById('catatanTolak').value = document.getElementById('verifikasiCatatan').value;
        });

        document.getElementById('verifikasiModal').addEventListener('click', function (event) {
            if (event.target === this) closeVerifikasiModal();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeVerifikasiModal();
        });
    </script>
@endsection
