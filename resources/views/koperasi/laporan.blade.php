@extends('koperasi.layouts.app')

@section('title', 'SOY YPIK PAM JAYA - Laporan Keuangan')

@section('koperasi_content')
    <!-- PAGE HEADER CARD (Matching Customer Design) -->
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#2563EB] text-white flex items-center justify-center shadow-md shadow-blue-600/25 shrink-0">
                <i data-lucide="bar-chart-3" class="w-6 h-6 text-white" stroke="white"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0F172A] tracking-tight">Laporan Keuangan</h1>
                <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">Kelola pencatatan jurnal dan buku besar secara otomatis berdasarkan transaksi koperasi.</p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <!-- Export Dropdown -->
            <div class="relative">
                <select onchange="if(this.value) window.location = this.value"
                    class="appearance-none bg-white border border-[#E2E8F0] rounded-xl pl-9 pr-8 py-2 text-xs font-bold text-[#0F172A] hover:bg-[#F8FAFC] transition shadow-sm cursor-pointer focus:outline-none focus:border-[#2563EB]">
                    <option value="">Download Laporan</option>
                    <option value="{{ route('koperasi.laporan.export', 'pdf') }}">PDF</option>
                    <option value="{{ route('koperasi.laporan.export', 'excel') }}">Excel (XLSX)</option>
                    <option value="{{ route('koperasi.laporan.export', 'csv') }}">CSV</option>
                </select>
                <i data-lucide="download" class="w-3.5 h-3.5 text-[#64748B] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#64748B] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>

            <!-- Import -->
            <button type="button" onclick="openLaporanImportModal()"
                class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-[#E2E8F0] rounded-xl text-xs font-bold text-[#0F172A] hover:bg-[#F8FAFC] transition shadow-sm">
                <i data-lucide="upload" class="w-3.5 h-3.5 text-[#64748B]"></i>
                <span>Import Kas Usaha</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <!-- Top 3 Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <!-- Card 1: Saldo Akhir -->
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-sm hover:shadow-md transition duration-200">
            <div class="flex items-center justify-between">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#2563EB] border border-blue-100 flex items-center justify-center shrink-0">
                    <i data-lucide="wallet" class="w-4.5 h-4.5"></i>
                </div>
                <span class="text-[10px] font-bold text-[#64748B] bg-[#F8FAFC] border border-[#E2E8F0] px-2.5 py-1 rounded-full tracking-wider uppercase">KESELURUHAN</span>
            </div>
            <div class="mt-4">
                <p class="text-xs font-bold text-[#64748B]">Saldo Akhir</p>
                <h3 id="stat-saldo-akhir" class="text-2xl font-extrabold text-[#0F172A] mt-1 tracking-tight">Rp 1.450.000.000</h3>
            </div>
        </div>

        <!-- Card 2: Total Pemasukan -->
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-sm hover:shadow-md transition duration-200">
            <div class="flex items-center justify-between">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                    <i data-lucide="trending-up" class="w-4.5 h-4.5"></i>
                </div>
                <span class="text-[10px] font-bold text-[#64748B] bg-[#F8FAFC] border border-[#E2E8F0] px-2.5 py-1 rounded-full tracking-wider uppercase">KESELURUHAN</span>
            </div>
            <div class="mt-4">
                <p class="text-xs font-bold text-[#64748B]">Total Pemasukan</p>
                <h3 id="stat-total-pemasukan" class="text-2xl font-extrabold text-[#0F172A] mt-1 tracking-tight">Rp 2.900.000.000</h3>
            </div>
        </div>

        <!-- Card 3: Total Pengeluaran -->
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-sm hover:shadow-md transition duration-200">
            <div class="flex items-center justify-between">
                <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center shrink-0">
                    <i data-lucide="trending-down" class="w-4.5 h-4.5"></i>
                </div>
                <span class="text-[10px] font-bold text-[#64748B] bg-[#F8FAFC] border border-[#E2E8F0] px-2.5 py-1 rounded-full tracking-wider uppercase">KESELURUHAN</span>
            </div>
            <div class="mt-4">
                <p class="text-xs font-bold text-[#64748B]">Total Pengeluaran</p>
                <h3 id="stat-total-pengeluaran" class="text-2xl font-extrabold text-[#0F172A] mt-1 tracking-tight">Rp 1.450.000.000</h3>
            </div>
        </div>
    </div>

    <!-- Ringkasan Periode Box -->
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-sm mt-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div class="flex items-center gap-2 text-[#0F172A]">
                <i data-lucide="calendar" class="w-4 h-4 text-[#64748B]"></i>
                <span class="text-sm font-extrabold tracking-tight">Ringkasan Periode:</span>
            </div>
            <!-- Period dropdown -->
            <div class="relative min-w-[170px]">
                <select id="select-periode-ringkasan" onchange="onPeriodChange(this.value)" class="w-full appearance-none bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2 pr-8 text-xs font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:bg-white transition duration-150 cursor-pointer">
                    <option value="all" selected>Semua Periode</option>
                </select>
                <i data-lucide="chevron-down" class="w-4 h-4 absolute right-3 top-1/2 -translate-y-1/2 text-[#64748B] pointer-events-none"></i>
            </div>
        </div>

        <!-- 4 Column Sub-Metrics Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Box 1: Total Transaksi -->
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 flex items-center gap-3.5">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-blue-50 border border-blue-100 text-[#2563EB] shrink-0">
                    <i data-lucide="file-text" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <span class="text-[10px] text-[#64748B] font-bold uppercase tracking-wider block">Total Transaksi</span>
                    <span id="period-total-transaksi" class="text-lg font-extrabold text-[#0F172A] mt-0.5 block">128</span>
                </div>
            </div>

            <!-- Box 2: Pemasukan -->
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 flex items-center gap-3.5">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-emerald-50 border border-emerald-100 text-emerald-600 shrink-0">
                    <i data-lucide="arrow-up-circle" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <span class="text-[10px] text-[#64748B] font-bold uppercase tracking-wider block">Pemasukan</span>
                    <span id="period-pemasukan" class="text-lg font-extrabold text-[#0F172A] mt-0.5 block">Rp 320.000.000</span>
                </div>
            </div>

            <!-- Box 3: Pengeluaran -->
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 flex items-center gap-3.5">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-rose-50 border border-rose-100 text-rose-600 shrink-0">
                    <i data-lucide="arrow-down-circle" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <span class="text-[10px] text-[#64748B] font-bold uppercase tracking-wider block">Pengeluaran</span>
                    <span id="period-pengeluaran" class="text-lg font-extrabold text-[#0F172A] mt-0.5 block">Rp 185.000.000</span>
                </div>
            </div>

            <!-- Box 4: Saldo Periode -->
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 flex items-center gap-3.5">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-blue-50 border border-blue-100 text-[#2563EB] shrink-0">
                    <i data-lucide="credit-card" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <span class="text-[10px] text-[#64748B] font-bold uppercase tracking-wider block">Saldo Periode</span>
                    <span id="period-saldo" class="text-lg font-extrabold text-[#0F172A] mt-0.5 block">Rp 135.000.000</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Table Card -->
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-sm mt-6">
        <!-- Top Controls Row -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 mb-5">
            <!-- Search & Filters -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-grow max-w-3xl">
                <!-- Search input -->
                <div class="relative flex-grow max-w-md">
                    <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#64748B] w-4 h-4"></i>
                    <input type="text" id="search-input" oninput="onSearchChange(this.value)" placeholder="Cari transaksi..." class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl pl-9 pr-3 py-2 text-xs font-medium text-[#0F172A] placeholder-[#64748B] focus:outline-none focus:border-[#2563EB] focus:bg-white transition duration-150">
                </div>

                <!-- Transaction Type Filter -->
                <div class="relative min-w-[160px]">
                    <select id="filter-type" onchange="onTypeFilterChange(this.value)" class="w-full appearance-none bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2 pr-8 text-xs font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:bg-white transition duration-150 cursor-pointer">
                        <option value="ALL">Semua Transaksi</option>
                        <option value="SIMPANAN">Simpanan</option>
                        <option value="PINJAMAN">Pinjaman</option>
                        <option value="KAS USAHA">Kas Usaha</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 absolute right-3 top-1/2 -translate-y-1/2 text-[#64748B] pointer-events-none"></i>
                </div>

                <!-- Date Period Filter -->
                <div class="relative min-w-[160px]">
                    <select id="filter-date" onchange="onDateFilterChange(this.value)" class="w-full appearance-none bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2 pr-8 text-xs font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:bg-white transition duration-150 cursor-pointer">
                        <option value="ALL">Filter Periode</option>
                        <option value="2024">Tahun 2024</option>
                        <option value="2023">Tahun 2023</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 absolute right-3 top-1/2 -translate-y-1/2 text-[#64748B] pointer-events-none"></i>
                </div>
            </div>

            <!-- Sort Group -->
            <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
                <div class="flex items-center">
                    <span class="text-xs font-semibold text-[#64748B] mr-2">Urutkan:</span>
                    <div class="relative min-w-[130px]">
                        <select id="sort-order" onchange="onSortChange(this.value)" class="w-full appearance-none bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3.5 py-2 pr-8 text-xs font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:bg-white transition duration-150 cursor-pointer">
                            <option value="NEWEST">Terbaru</option>
                            <option value="OLDEST">Terlama</option>
                            <option value="HIGHEST">Nominal Terbesar</option>
                            <option value="LOWEST">Nominal Terkecil</option>
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 absolute right-3 top-1/2 -translate-y-1/2 text-[#64748B] pointer-events-none"></i>
                    </div>
                </div>

                <!-- Sort Button -->
                <button onclick="toggleSortDirection()" class="w-8 h-8 rounded-xl bg-white border border-[#E2E8F0] flex items-center justify-center text-[#64748B] hover:text-[#0F172A] hover:bg-[#F8FAFC] transition shadow-sm">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- Unified Table -->
        <div class="overflow-x-auto border border-[#E2E8F0] rounded-2xl">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="py-3.5 px-5 text-[11px] font-bold text-[#64748B] uppercase tracking-wider">Tanggal</th>
                        <th class="py-3.5 px-5 text-[11px] font-bold text-[#64748B] uppercase tracking-wider">Jenis Transaksi</th>
                        <th class="py-3.5 px-5 text-[11px] font-bold text-[#64748B] uppercase tracking-wider">Keterangan</th>
                        <th class="py-3.5 px-5 text-[11px] font-bold text-[#64748B] uppercase tracking-wider text-left">Nominal</th>
                        <th class="py-3.5 px-5 text-[11px] font-bold text-[#64748B] uppercase tracking-wider text-center w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody id="transaction-table-body" class="divide-y divide-[#E2E8F0] text-xs">
                    <!-- Dynamic rendering via JavaScript -->
                </tbody>
            </table>
        </div>

        <!-- Table Footer / Pagination -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-5 pt-3 border-t border-[#E2E8F0]">
            <div id="table-entries-info" class="text-xs font-semibold text-[#64748B]">
                Menampilkan 1-10 dari 128 transaksi
            </div>

            <!-- Pagination buttons -->
            <div id="pagination-controls" class="flex items-center gap-1.5">
                <!-- Buttons will be generated dynamically -->
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Data sets passed from Controller
        const realDataList = @json($realTransactions);
        const realTotalSaldo = "{{ number_format($realSaldoAkhir, 0, ',', '.') }}";
        const realTotalIn = "{{ number_format($realTotalPemasukan, 0, ',', '.') }}";
        const realTotalOut = "{{ number_format($realTotalPengeluaran, 0, ',', '.') }}";
        
        const realPeriodInfo = {
            count: "{{ $realPeriodTransaksiCount }}",
            pemasukan: "Rp {{ number_format($realPeriodPemasukan, 0, ',', '.') }}",
            pengeluaran: "Rp {{ number_format($realPeriodPengeluaran, 0, ',', '.') }}",
            saldo: "Rp {{ number_format($realPeriodSaldo, 0, ',', '.') }}"
        };
let filteredDataset = [];
        let currentPage = 1;
        const itemsPerPage = 10;

        let searchQuery = '';
        let typeFilter = 'ALL';
        let dateFilter = 'ALL';
        let sortBy = 'NEWEST';

        document.addEventListener('DOMContentLoaded', () => {
            renderPeriodSummaryOptions();
            renderDashboard();
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });

        function renderPeriodSummaryOptions() {
            const select = document.getElementById('select-periode-ringkasan');
            if (!select) return;

            const years = [...new Set(realDataList
                .map(item => (item.raw_date || '').slice(0, 4))
                .filter(year => /^\d{4}$/.test(year)))].sort().reverse();

            let html = '<option value="all">Semua Periode</option><option value="month">Bulan Ini</option>';
            years.forEach(year => {
                html += `<option value="${year}">Tahun ${year}</option>`;
            });
            select.innerHTML = html;
        }

        function onPeriodChange(period) {
            const tCount = document.getElementById('period-total-transaksi');
            const pIn = document.getElementById('period-pemasukan');
            const pOut = document.getElementById('period-pengeluaran');
            const pSaldo = document.getElementById('period-saldo');

            const now = new Date();
            const currentYear = String(now.getFullYear());
            const currentMonth = String(now.getMonth() + 1).padStart(2, '0');
            const currentYearMonth = `${currentYear}-${currentMonth}`;

            const items = realDataList.filter(item => {
                const rawDate = item.raw_date || '';
                if (period === 'all') return true;
                if (period === 'month') return rawDate.startsWith(currentYearMonth);
                return rawDate.startsWith(`${period}-`);
            });

            const pemasukan = items
                .filter(item => item.is_positive)
                .reduce((total, item) => total + (Number(item.nominal) || 0), 0);
            const pengeluaran = items
                .filter(item => !item.is_positive)
                .reduce((total, item) => total + (Number(item.nominal) || 0), 0);

            tCount.innerText = items.length;
            pIn.innerText = formatRupiah(pemasukan);
            pOut.innerText = formatRupiah(pengeluaran);
            pSaldo.innerText = formatRupiah(pemasukan - pengeluaran);
        }

        function onSearchChange(val) {
            searchQuery = val.trim().toLowerCase();
            currentPage = 1;
            applyFilters();
        }

        function onTypeFilterChange(val) {
            typeFilter = val;
            currentPage = 1;
            applyFilters();
        }

        function renderPeriodFilterOptions(dataSrc) {
            const selectEl = document.getElementById('filter-date');
            if (!selectEl) return;

            const years = new Set();
            dataSrc.forEach(item => {
                if (item.raw_date) {
                    const parts = item.raw_date.split('-');
                    if (parts[0] && parts[0].length === 4 && !isNaN(parts[0])) {
                        years.add(parts[0]);
                    }
                }
            });

            const sortedYears = Array.from(years).sort((a, b) => b - a);

            let html = '<option value="ALL">Semua Periode</option>';
            sortedYears.forEach(year => {
                html += `<option value="${year}">Tahun ${year}</option>`;
            });

            selectEl.innerHTML = html;
            
            if (dateFilter !== 'ALL' && !years.has(dateFilter)) {
                dateFilter = 'ALL';
            }
            selectEl.value = dateFilter;
        }

        function onDateFilterChange(val) {
            dateFilter = val;
            currentPage = 1;
            applyFilters();
        }

        function onSortChange(val) {
            sortBy = val;
            applyFilters();
        }

        function toggleSortDirection() {
            const sortSelect = document.getElementById('sort-order');
            if (sortSelect.value === 'NEWEST') {
                sortSelect.value = 'OLDEST';
            } else if (sortSelect.value === 'OLDEST') {
                sortSelect.value = 'NEWEST';
            } else if (sortSelect.value === 'HIGHEST') {
                sortSelect.value = 'LOWEST';
            } else {
                sortSelect.value = 'HIGHEST';
            }
            sortBy = sortSelect.value;
            applyFilters();
        }

        function formatRupiah(angka) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka || 0);
        }

        function viewTransactionDetailsByIndex(itemIndex) {
            const item = filteredDataset[itemIndex];
            if (!item) return;

            if (item.jenis === 'SIMPANAN' || item.jenis === 'KAS USAHA') {
                document.getElementById('detailTxId').innerText = item.tx_id || '-';
                document.getElementById('detailTxDate').innerText = item.tanggal || '-';
                document.getElementById('detailMemberId').innerText = item.member_id || '-';
                document.getElementById('detailMemberName').innerText = item.member_name || '-';
                document.getElementById('detailTxDesc').innerText = item.keterangan || '-';
                
                const sign = item.is_positive ? '+' : '-';
                const amtEl = document.getElementById('detailTxAmount');
                amtEl.innerText = `${sign} ${formatRupiah(item.nominal)}`;

                const titleEl = document.getElementById('modalTxTitle');
                const labelEl = document.getElementById('modalTxTypeLabel');
                const badgeContainer = document.getElementById('detailTxTypeBadge');
                
                if (item.jenis === 'SIMPANAN') {
                    titleEl.innerText = 'Detail Simpanan';
                    labelEl.innerText = 'Jenis Simpanan';
                    badgeContainer.innerHTML = `<span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">${kopEsc(item.sub_jenis || 'Simpanan')}</span>`;
                } else {
                    titleEl.innerText = 'Detail Kas Usaha';
                    labelEl.innerText = 'Kategori';
                    badgeContainer.innerHTML = `<span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-600 border border-purple-200">Kas Usaha</span>`;
                }

                document.getElementById('detailTransactionModal').classList.remove('hidden');
            } else if (item.jenis === 'PINJAMAN') {
                document.getElementById('detailLoanId').innerText = item.loan_id || '-';
                document.getElementById('detailLoanDate').innerText = item.tanggal || '-';
                document.getElementById('detailLoanMemberId').innerText = item.member_id || '-';
                document.getElementById('detailLoanMemberName').innerText = item.member_name || '-';
                document.getElementById('detailLoanAmount').innerText = formatRupiah(item.nominal);
                document.getElementById('detailLoanTenor').innerText = (item.tenor || 12) + ' Bulan';
                document.getElementById('detailLoanProgress').innerText = `${item.paid || 0} / ${item.tenor || 12} Bulan`;
                document.getElementById('detailLoanRemaining').innerText = item.remaining > 0 ? formatRupiah(item.remaining) : 'Rp 0';
                
                const statusBadge = document.getElementById('detailLoanStatus');
                const statusText = (item.status || 'Aktif').toUpperCase();
                statusBadge.innerText = statusText;
                statusBadge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold inline-block border';
                
                if (statusText === 'LUNAS') {
                    statusBadge.classList.add('bg-emerald-50', 'text-emerald-600', 'border-emerald-200');
                } else if (statusText === 'MENUNGGAK') {
                    statusBadge.classList.add('bg-rose-50', 'text-rose-600', 'border-rose-200');
                } else {
                    statusBadge.classList.add('bg-blue-50', 'text-[#2563EB]', 'border-blue-200');
                }

                document.getElementById('detailLoanModal').classList.remove('hidden');
            }
        }

        function closeDetailTransactionModal() {
            document.getElementById('detailTransactionModal').classList.add('hidden');
        }

        function closeDetailLoanModal() {
            document.getElementById('detailLoanModal').classList.add('hidden');
        }

        function renderDashboard() {
            const cardSaldo = document.getElementById('stat-saldo-akhir');
            const cardIn = document.getElementById('stat-total-pemasukan');
            const cardOut = document.getElementById('stat-total-pengeluaran');

            cardSaldo.innerText = `Rp ` + realTotalSaldo;
            cardIn.innerText = `Rp ` + realTotalIn;
            cardOut.innerText = `Rp ` + realTotalOut;

            renderPeriodFilterOptions(realDataList);

            const currentPeriodVal = document.getElementById('select-periode-ringkasan').value;
            onPeriodChange(currentPeriodVal);

            applyFilters();
        }

        function applyFilters() {
            const dataSrc = realDataList;
            
            filteredDataset = dataSrc.filter(item => {
                const keterangan = (item.keterangan || '').toLowerCase();
                const jenis = (item.jenis || '').toLowerCase();
                const tanggal = (item.tanggal || '').toLowerCase();

                const termMatches = keterangan.includes(searchQuery) ||
                                    jenis.includes(searchQuery) ||
                                    tanggal.includes(searchQuery);
                
                const typeMatches = typeFilter === 'ALL' || item.jenis === typeFilter;

                let dateMatches = true;
                if (dateFilter !== 'ALL') {
                    dateMatches = item.raw_date && item.raw_date.startsWith(dateFilter);
                }

                return termMatches && typeMatches && dateMatches;
            });

            filteredDataset.sort((a, b) => {
                if (sortBy === 'NEWEST') {
                    return new Date(b.raw_date) - new Date(a.raw_date);
                } else if (sortBy === 'OLDEST') {
                    return new Date(a.raw_date) - new Date(b.raw_date);
                } else if (sortBy === 'HIGHEST') {
                    return b.nominal - a.nominal;
                } else if (sortBy === 'LOWEST') {
                    return a.nominal - b.nominal;
                }
                return 0;
            });

            renderTablePage();
        }

        function renderTablePage() {
            const tbody = document.getElementById('transaction-table-body');
            tbody.innerHTML = '';

            const totalItems = filteredDataset.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage) || 1;

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            
            const pageData = filteredDataset.slice(startIndex, endIndex);

            if (pageData.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="py-8 text-center text-xs font-semibold text-[#64748B]">Tidak ada transaksi yang cocok dengan filter.</td>
                    </tr>
                `;
            } else {
                pageData.forEach((item, index) => {
                    let badgeClass = '';
                    if (item.jenis === 'SIMPANAN') {
                        badgeClass = 'text-emerald-600 bg-emerald-50 border border-emerald-200';
                    } else if (item.jenis === 'PINJAMAN') {
                        badgeClass = 'text-[#2563EB] bg-blue-50 border border-blue-200';
                    } else {
                        badgeClass = 'text-purple-600 bg-purple-50 border border-purple-200';
                    }

                    const sign = item.is_positive ? '+' : '-';
                    const nominalColorClass = 'text-[#0F172A] font-bold';
                    const formattedNominal = `${sign} Rp ${new Intl.NumberFormat('id-ID').format(item.nominal)}`;

                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-[#F8FAFC] transition duration-150 border-b border-[#E2E8F0]';
                    tr.innerHTML = `
                        <td class="py-3.5 px-5 text-xs font-medium text-[#64748B] whitespace-nowrap">${kopEsc(item.tanggal)}</td>
                        <td class="py-3.5 px-5">
                            <span class="inline-flex items-center px-2.5 py-0.5 text-[10px] font-extrabold rounded-full ${badgeClass}">${kopEsc(item.jenis)}</span>
                        </td>
                        <td class="py-3.5 px-5 text-xs font-bold text-[#0F172A]">${kopEsc(item.keterangan)}</td>
                        <td class="py-3.5 px-5 text-xs text-left whitespace-nowrap ${nominalColorClass}">${formattedNominal}</td>
                        <td class="py-3.5 px-5 text-center">
                            <button onclick="viewTransactionDetailsByIndex(${startIndex + index})" class="w-8 h-8 rounded-xl bg-blue-50 text-[#2563EB] border border-blue-200/80 inline-flex items-center justify-center hover:bg-[#2563EB] hover:text-white transition-all duration-150 cursor-pointer shadow-sm group" title="Lihat Detail">
                                <i data-lucide="eye" class="w-4 h-4 text-[#2563EB] group-hover:text-white"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            if (typeof lucide !== 'undefined') lucide.createIcons();

            const entriesInfo = document.getElementById('table-entries-info');
            if (totalItems === 0) {
                entriesInfo.innerText = 'Menampilkan 0-0 dari 0 transaksi';
            } else {
                entriesInfo.innerText = `Menampilkan ${startIndex + 1}-${endIndex} dari ${totalItems} transaksi`;
            }

            renderPaginationControls(totalPages);
        }

        function renderPaginationControls(totalPages) {
            const wrapper = document.getElementById('pagination-controls');
            wrapper.innerHTML = '';

            const prevBtn = document.createElement('button');
            prevBtn.className = `p-1.5 rounded-xl bg-white border border-[#E2E8F0] text-[#64748B] hover:text-[#0F172A] hover:bg-[#F8FAFC] transition duration-150 shadow-sm ${currentPage === 1 ? 'opacity-40 pointer-events-none' : ''}`;
            prevBtn.onclick = () => changePage(currentPage - 1);
            prevBtn.innerHTML = `<i data-lucide="chevron-left" class="w-4 h-4"></i>`;
            wrapper.appendChild(prevBtn);

            const maxVisiblePages = 5;
            let startPage = 1;
            let endPage = totalPages;

            if (totalPages > maxVisiblePages) {
                const half = Math.floor(maxVisiblePages / 2);
                if (currentPage <= half) {
                    endPage = maxVisiblePages;
                } else if (currentPage + half >= totalPages) {
                    startPage = totalPages - maxVisiblePages + 1;
                } else {
                    startPage = currentPage - half;
                    endPage = currentPage + half;
                }
            }

            if (startPage > 1) {
                const btn = createPageButton(1);
                wrapper.appendChild(btn);
                if (startPage > 2) {
                    const span = document.createElement('span');
                    span.className = 'text-xs text-[#64748B] font-semibold px-1';
                    span.innerText = '...';
                    wrapper.appendChild(span);
                }
            }

            for (let p = startPage; p <= endPage; p++) {
                const btn = createPageButton(p);
                wrapper.appendChild(btn);
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    const span = document.createElement('span');
                    span.className = 'text-xs text-[#64748B] font-semibold px-1';
                    span.innerText = '...';
                    wrapper.appendChild(span);
                }
                const btn = createPageButton(totalPages);
                wrapper.appendChild(btn);
            }

            const nextBtn = document.createElement('button');
            nextBtn.className = `p-1.5 rounded-xl bg-white border border-[#E2E8F0] text-[#64748B] hover:text-[#0F172A] hover:bg-[#F8FAFC] transition duration-150 shadow-sm ${currentPage === totalPages ? 'opacity-40 pointer-events-none' : ''}`;
            nextBtn.onclick = () => changePage(currentPage + 1);
            nextBtn.innerHTML = `<i data-lucide="chevron-right" class="w-4 h-4"></i>`;
            wrapper.appendChild(nextBtn);

            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        function createPageButton(pageNumber) {
            const btn = document.createElement('button');
            if (pageNumber === currentPage) {
                btn.className = 'w-7 h-7 rounded-lg flex items-center justify-center bg-[#2563EB] text-white text-xs font-bold shadow-sm';
            } else {
                btn.className = 'w-7 h-7 rounded-lg flex items-center justify-center bg-white border border-[#E2E8F0] text-xs font-bold text-[#64748B] hover:text-[#0F172A] hover:bg-[#F8FAFC] transition shadow-sm';
                btn.onclick = () => changePage(pageNumber);
            }
            btn.innerText = pageNumber;
            return btn;
        }

        function changePage(pageNumber) {
            currentPage = pageNumber;
            renderTablePage();
            document.getElementById('search-input').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function openLaporanImportModal() {
            document.getElementById('laporanImportModal').classList.remove('hidden');
        }

        function closeLaporanImportModal() {
            document.getElementById('laporanImportModal').classList.add('hidden');
        }
    </script>
@endsection

@push('modals')
    <!-- IMPORT LAPORAN MODAL -->
    <div id="laporanImportModal" class="fixed inset-0 flex items-center justify-center p-4 z-50 bg-black/40 hidden">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-[#0F172A]">Import Transaksi Kas Usaha</h3>
                    <p class="text-xs text-[#64748B] mt-0.5">Format: tanggal, jenis_transaksi, keterangan, nominal.</p>
                </div>
                <button type="button" onclick="closeLaporanImportModal()" class="text-[#64748B] hover:text-[#0F172A] text-xl leading-none">Ã—</button>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 mb-4 text-xs text-blue-700">
                Jenis yang valid: <strong>PENERIMAAN</strong>, <strong>PENGELUARAN</strong>, <strong>MODAL</strong>.
                Baris tidak valid akan dilewati otomatis.
            </div>

            <form action="{{ route('koperasi.laporan.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">File Excel</label>
                    <input type="file" name="file" required accept=".xlsx,.xls"
                        class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl px-3 py-2 text-xs text-[#0F172A] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#2563EB] file:text-white hover:file:bg-[#1D4ED8] cursor-pointer">
                    <p class="text-[11px] text-[#64748B] mt-1.5">
                        Belum punya formatnya?
                        <a href="{{ route('koperasi.laporan.template') }}" class="text-[#2563EB] font-bold hover:underline">Download template</a>
                    </p>
                </div>

                <div class="flex items-center gap-3 justify-end">
                    <button type="button" onclick="closeLaporanImportModal()"
                        class="px-4 py-2 text-xs font-semibold text-[#64748B] hover:text-[#0F172A] bg-white border border-[#E2E8F0] hover:bg-[#F8FAFC] rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-bold text-white bg-[#2563EB] hover:bg-[#1D4ED8] rounded-xl transition shadow-md shadow-blue-600/20">
                        Import
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- DETAIL TRANSACTION MODAL (Simpanan & Kas Usaha) -->
    <div id="detailTransactionModal" class="fixed inset-0 flex items-center justify-center p-4 z-50 bg-slate-900/50 backdrop-blur-sm hidden">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-6">
            <div class="flex justify-between items-center pb-3 border-b border-[#E2E8F0]">
                <h3 id="modalTxTitle" class="text-base font-extrabold text-[#0F172A]">Detail Transaksi</h3>
                <button onclick="closeDetailTransactionModal()" class="text-[#64748B] hover:text-[#0F172A] p-1 rounded-lg hover:bg-[#F8FAFC] transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">ID Transaksi</label>
                    <span class="text-sm font-bold text-[#0F172A]" id="detailTxId">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Tanggal</label>
                    <span class="text-sm font-bold text-[#0F172A]" id="detailTxDate">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">ID Anggota</label>
                    <span class="text-sm font-bold text-[#64748B]" id="detailMemberId">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Nama Anggota</label>
                    <span class="text-sm font-bold text-[#0F172A]" id="detailMemberName">-</span>
                </div>
                <div>
                    <label id="modalTxTypeLabel" class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Jenis Simpanan</label>
                    <div id="detailTxTypeBadge" class="mt-1"></div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Nominal</label>
                    <span class="text-sm font-extrabold text-[#0F172A]" id="detailTxAmount">-</span>
                </div>
                <div class="col-span-2 pt-3 border-t border-[#E2E8F0]">
                    <label class="block text-[11px] font-bold text-[#64748B] mb-1 uppercase tracking-wider">Keterangan</label>
                    <p class="text-xs text-[#0F172A] leading-relaxed" id="detailTxDesc">-</p>
                </div>
            </div>
            
            <div class="flex justify-end pt-3 border-t border-[#E2E8F0]">
                <button type="button" onclick="closeDetailTransactionModal()" class="px-4 py-2 text-xs font-semibold text-[#64748B] hover:text-[#0F172A] bg-white border border-[#E2E8F0] hover:bg-[#F8FAFC] rounded-xl transition duration-150">Tutup</button>
            </div>
        </div>
    </div>

    <!-- DETAIL LOAN MODAL -->
    <div id="detailLoanModal" class="fixed inset-0 flex items-center justify-center p-4 z-50 bg-slate-900/50 backdrop-blur-sm hidden">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-6">
            <div class="flex justify-between items-center pb-3 border-b border-[#E2E8F0]">
                <h3 class="text-base font-extrabold text-[#0F172A]">Detail Pinjaman</h3>
                <button onclick="closeDetailLoanModal()" class="text-[#64748B] hover:text-[#0F172A] p-1 rounded-lg hover:bg-[#F8FAFC] transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">ID Kontrak</label>
                    <span class="text-sm font-bold text-[#0F172A] break-all" id="detailLoanId">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Tanggal Pengajuan</label>
                    <span class="text-sm font-bold text-[#0F172A]" id="detailLoanDate">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">ID Anggota</label>
                    <span class="text-sm font-bold text-[#64748B]" id="detailLoanMemberId">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Nama Anggota</label>
                    <span class="text-sm font-bold text-[#0F172A]" id="detailLoanMemberName">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Nominal Pinjaman</label>
                    <span class="text-sm font-extrabold text-[#0F172A]" id="detailLoanAmount">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Tenor</label>
                    <span class="text-sm font-bold text-[#0F172A]" id="detailLoanTenor">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Progress Cicilan</label>
                    <span class="text-sm font-bold text-[#0F172A]" id="detailLoanProgress">-</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-0.5 uppercase tracking-wider">Sisa Pinjaman</label>
                    <span class="text-sm font-extrabold text-[#2563EB]" id="detailLoanRemaining">-</span>
                </div>
                <div class="col-span-2">
                    <label class="block text-[11px] font-bold text-[#64748B] mb-1.5 uppercase tracking-wider">Status</label>
                    <span id="detailLoanStatus" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold inline-block border">-</span>
                </div>
            </div>

            <div class="flex justify-end pt-3 border-t border-[#E2E8F0]">
                <button type="button" onclick="closeDetailLoanModal()" class="px-4 py-2 text-xs font-semibold text-[#64748B] hover:text-[#0F172A] bg-white border border-[#E2E8F0] hover:bg-[#F8FAFC] rounded-xl transition duration-150">Tutup</button>
            </div>
        </div>
    </div>
@endpush
