@extends('layouts.app')

@section('section_name', 'Tirta Jatik Pers — Review Naskah')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>

.tjp-shell { font-family: 'Inter', sans-serif; color: var(--text-primary, #0F172A); }


        .tjp-shell {
            /* Palette Resmi Tirta Jatik Pers (Sesuai Halaman Utama) */
            --primary:        #09509F;           /* Royal Blue */
            --primary-bright: #1D70D0;
            --primary-dim:    #05336B;
            --primary-glow:   rgba(9, 80, 159, 0.16);
            --primary-tint:   #EFF6FF;
            --accent:         #09509F;
            --accent-gold:    #FBBC00;           /* Jatik Gold */
            --accent-gold-dark: #D97706;
            --accent-gold-tint: #FFFBEB;
            --accent-green:   #1F9B4A;
            --accent-red:     #E7332A;
            --bg-body:        #F8FAFC;
            --bg-sidebar:     #FFFFFF;
            --bg-card:        #FFFFFF;
            --bg-card-hover:  #F8FAFC;
            --bg-input:       #FFFFFF;
            --bg-elevated:    #F1F5F9;
            --border-color:   #E2E8F0;
            --border-light:   #F1F5F9;
            --text-primary:   #0F172A;
            --text-secondary: #475569;
            --text-muted:     #94A3B8;
            --status-review-bg:      rgba(9, 80, 159, 0.1);
            --status-review-text:    #09509F;
            --status-published-bg:   rgba(31, 155, 74, 0.12);
            --status-published-text: #1F9B4A;
            --status-draft-bg:       #F1F5F9;
            --status-draft-text:     #64748B;
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 64px;
        }

/* Sidebar */
        

        

        /* Main Content */
        .tjp-shell .main-content { flex:1; margin-left: 0; width: 100%; max-width: 100%; padding:0 36px 48px; transition:margin-left 0.3s cubic-bezier(.4, 0, .2, 1); }

        .tjp-shell .main-content.expanded { margin-left: 0; }


        /* Top Header */
        .tjp-shell .top-header { display:flex; justify-content:space-between; align-items:center; padding:20px 0; }

        .tjp-shell .search-container { position:relative; width:340px; }

        .tjp-shell .search-container i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:.875rem; }

        .tjp-shell .search-input { width:100%; padding:10px 14px 10px 38px; border:1px solid var(--border-color); background:var(--bg-card); border-radius:10px; font-size:.875rem; outline:none; color:var(--text-primary); transition:border-color 0.2s, box-shadow 0.2s; }

        .tjp-shell .search-input::placeholder { color:var(--text-muted); }

        .tjp-shell .search-input:focus { border-color:var(--primary-dim); box-shadow:0 0 0 3px var(--primary-glow); }


        .tjp-shell .header-actions { 
            display:flex; 
            align-items:center; 
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            padding: 4px 12px 4px 4px;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            gap: 0;
        }

        .tjp-shell .header-icon-btn { width:38px; height:38px; display:flex; align-items:center; justify-content:center; border-radius:12px; border:none; background:transparent; color:var(--text-secondary); cursor:pointer; transition:all 0.2s; position:relative; font-size:1.1rem; }

        .tjp-shell .header-icon-btn:hover { background:rgba(255,255,255,0.05); color:var(--primary-bright); }

        .tjp-shell .header-divider { width:1px; height:24px; background:var(--border-color); margin:0 12px 0 8px; opacity: 0.6; }

        .tjp-shell .notif-dot { position:absolute; top:10px; right:10px; width:6px; height:6px; background:#f87171; border-radius:50%; border:1.5px solid var(--bg-card); }

        
        .tjp-shell .user-avatar-circle { 
            width: 32px; 
            height: 32px; 
            border-radius: 50%; 
            background: linear-gradient(135deg, var(--primary), var(--primary-bright)); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden; 
            border: 1px solid var(--border-color); 
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .tjp-shell .user-avatar-circle img { width: 100%; height: 100%; object-fit: cover; }


        /* Page Layout */
        .tjp-shell .page-title { font-size: 1.75rem; font-weight: 700; color: var(--text-primary); margin-top: 10px; margin-bottom: 24px; }


        /* Filter Pills Container */
        .tjp-shell .filter-container {
            display: inline-flex;
            background: rgba(12, 26, 34, 0.6);
            border: 1px solid var(--border-color);
            padding: 4px;
            border-radius: 12px;
            gap: 4px;
            margin-bottom: 24px;
        }

        .tjp-shell .filter-pill {
            background: transparent;
            border: none;
            color: var(--text-muted);
            padding: 8px 18px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-block;
            text-decoration: none;
        }

        .tjp-shell .filter-pill:hover {
            color: var(--text-primary);
        }

        .tjp-shell .filter-pill.active {
            background: var(--primary);
            color: var(--bg-body);
            font-weight: 700;
        }


        /* Review Naskah Main Card Table — sama seperti buku-terbit */
        .tjp-shell .table-card, .tjp-shell .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-top: 2px solid var(--primary-dim);
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,.2);
            position: relative;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s;
            margin-bottom: 24px;
        }

        .tjp-shell .table-card::after, .tjp-shell .card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 14px;
            background: linear-gradient(145deg, rgba(59, 195, 189, 0.03), transparent 60%);
            pointer-events: none;
        }

        .tjp-shell .table-card:hover, .tjp-shell .card:hover {
            transform: translateY(-4px);
            border-top-color: var(--primary);
            box-shadow: 0 12px 32px rgba(0,0,0,.3), 0 0 0 1px rgba(59, 195, 189, 0.1);
        }


        .tjp-shell .table-container { width: 100%; overflow-x: auto; }

        .tjp-shell table { width: 100%; border-collapse: collapse; }

        .tjp-shell th { 
            text-align: left; 
            padding: 0 0 14px; 
            font-size: .75rem; 
            color: var(--text-muted); 
            font-weight: 600; 
            text-transform: uppercase; 
            letter-spacing: .4px; 
            border-bottom: 1px solid var(--border-color); 
        }

        .tjp-shell td { 
            padding: 16px 0; 
            border-bottom: 1px solid var(--border-light); 
            vertical-align: middle; 
            font-size: .875rem;
        }

        .tjp-shell tr:last-child td { border-bottom: none; }

        
        .tjp-shell .judul-wrapper { display: flex; flex-direction: column; gap: 4px; }

        .tjp-shell .judul-naskah { font-weight: 700; font-size: .95rem; color: var(--text-primary); line-height: 1.45; }

        .tjp-shell .naskah-id { font-size: 0.75rem; font-weight: 600; color: var(--primary); }

        
        .tjp-shell .penulis-name { font-size: .875rem; color: var(--text-secondary); font-weight: 500; }

        
        /* Status Badges — sama seperti buku-terbit */
        .tjp-shell .status-badge { 
            display: inline-flex; 
            align-items: center;
            gap: 5px;
            padding: 5px 12px; 
            border-radius: 20px; 
            font-size: .75rem; 
            font-weight: 600; 
            white-space: nowrap;
        }

        .tjp-shell .status-badge::before {
            content: '';
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .tjp-shell .status-badge.disetujui { background: rgba(31, 155, 74, 0.12); color: #1F9B4A; }

        .tjp-shell .status-badge.disetujui::before { background: #1F9B4A; }

        .tjp-shell .status-badge.peninjauan { background: rgba(59, 130, 246, 0.12); color: #60A5FA; }

        .tjp-shell .status-badge.peninjauan::before { background: #60A5FA; }

        .tjp-shell .status-badge.ditolak { background: rgba(239, 68, 68, 0.12); color: #F87171; }

        .tjp-shell .status-badge.ditolak::before { background: #F87171; }

        .tjp-shell .status-badge.revisi { background: rgba(156, 163, 175, 0.15); color: #9CA3AF; }

        .tjp-shell .status-badge.revisi::before { background: #9CA3AF; }

        
        .tjp-shell .waktu-wrapper { display: flex; flex-direction: column; gap: 2px; }

        .tjp-shell .waktu-text { font-size: .825rem; color: var(--text-primary); font-weight: 500; }

        .tjp-shell .waktu-jam { font-size: .775rem; color: var(--text-muted); }


        /* Action Button */
        .tjp-shell .btn-review { 
            background: var(--primary); 
            color: var(--bg-body); 
            border: none;
            border-radius: 20px;
            padding: 8px 22px;
            font-size: 0.825rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .tjp-shell .btn-review:hover { 
            background: var(--primary-bright); 
            transform: translateY(-2px); 
            box-shadow: 0 4px 12px var(--primary-glow); 
        }


        /* Pagination & Footer */
        .tjp-shell .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 24px;
            padding: 4px 16px;
        }

        .tjp-shell .footer-text {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        
        .tjp-shell .pagination-container {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tjp-shell .page-btn {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: transparent;
            color: var(--text-secondary);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-shell .page-btn:hover:not(.disabled):not(.active) {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-glow);
        }

        .tjp-shell .page-btn.active {
            background: var(--primary);
            color: var(--bg-body);
            border-color: var(--primary);
            font-weight: 700;
        }

        .tjp-shell .page-btn.disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }


    
        /* User Wrapper & Dropdown from User Profile */
        .tjp-shell .user-wrapper { position:relative; }

        .tjp-shell .user-header { display:flex; align-items:center; gap:12px; padding:4px 8px; border-radius:12px; cursor:pointer; transition:all 0.2s; }

        .tjp-shell .user-header:hover { background:rgba(255,255,255,0.05); }

        .tjp-shell .user-avatar-sm { width:40px; height:40px; background: linear-gradient(135deg, var(--primary), var(--primary-bright)); color:#fff; border-radius:12px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1rem; box-shadow: 0 4px 12px rgba(59, 195, 189,0.3); }

        .tjp-shell .user-header-info { display:flex; flex-direction:column; gap:0; }

        .tjp-shell .user-header-name { font-weight:700; font-size:.9375rem; color:var(--text-primary); line-height:1.2; }

        .tjp-shell .user-header-role { font-size:.75rem; color:var(--text-muted); line-height:1.2; font-weight: 500; }

        .tjp-shell .user-dropdown {
            position:absolute;
            top:calc(100% + 12px);
            right:0;
            width:240px;
            background:var(--bg-card);
            border:1px solid var(--border-color);
            border-radius:16px;
            box-shadow:0 10px 40px rgba(0,0,0,0.5), 0 0 0 1px rgba(59, 195, 189,0.08);
            display:none;
            flex-direction:column;
            z-index:1000;
            overflow:hidden;
            transform-origin: top right;
            animation: dropdownFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes dropdownFadeIn {
            from { opacity:0; transform:scale(0.95) translateY(-10px); }
            to { opacity:1; transform:scale(1) translateY(0); }
        }

        .tjp-shell .user-dropdown-item {
            display:flex;
            align-items:center;
            gap:12px;
            padding:12px 18px;
            color:var(--text-secondary);
            text-decoration:none;
            font-size:.875rem;
            font-weight:600;
            transition:all 0.15s ease;
        }

        .tjp-shell .user-dropdown-item:hover { background:rgba(59, 195, 189, 0.08); color:var(--primary-bright); }

        .tjp-shell .user-dropdown-item.active { background:var(--primary-glow); color:var(--primary-bright); }

        .tjp-shell .user-dropdown-item i { font-size:1.05rem; width:20px; text-align:center; }

        .tjp-shell .user-dropdown-divider { height:1px; background:var(--border-color); margin:4px 0; }



</style>
<div class="tjp-shell">
<main class="main-content" id="mainContent">
        <header class="top-header">
            <div class="search-container">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" class="search-input" id="searchInput" placeholder="Cari naskah atau ISBN...">
            </div>
            <div class="header-actions" style="padding: 4px; border-radius: 16px;">
                <div class="user-wrapper">
                    @php
                        $db_user_name = Illuminate\Support\Facades\DB::table('akun_pengguna')->where('id', auth()->id())->value('name') ?? (auth()->user()->name ?? 'Admin') ?? 'Admin';
                    @endphp
                    <div class="user-header" id="userToggle">
                        <div class="user-avatar-sm">{{ substr($db_user_name, 0, 1) }}</div>
                        <div class="user-header-info">
                            <div class="user-header-name">{{ $db_user_name }}</div>
                        </div>
                        <i class="fa-solid fa-chevron-down" style="font-size:.625rem;color:var(--text-muted);margin-left:4px"></i>
                    </div>
                    <div class="user-dropdown" id="userDropdown">
                        <a href="/profile" class="user-dropdown-item"><i class="fa-regular fa-user"></i><span>Profil Saya</span></a>
                        <div class="user-dropdown-divider"></div>
                        <a href="#" class="user-dropdown-item logout" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();"><i class="fa-solid fa-arrow-right-from-bracket"></i><span>Keluar</span></a>
                    </div>
                </div>
                <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>

        </header>

        <h1 class="page-title">Review Naskah</h1>

        <!-- Filter Pills Container -->
        <div class="filter-container">
            <a href="/admin/review-naskah?status=all" class="filter-pill {{ $status === 'all' ? 'active' : '' }}">Semua</a>
            <a href="/admin/review-naskah?status=disetujui" class="filter-pill {{ $status === 'disetujui' ? 'active' : '' }}">Disetujui</a>
            <a href="/admin/review-naskah?status=peninjauan" class="filter-pill {{ $status === 'peninjauan' ? 'active' : '' }}">Peninjauan</a>
            <a href="/admin/review-naskah?status=revisi" class="filter-pill {{ $status === 'revisi' ? 'active' : '' }}">Revisi</a>
            <a href="/admin/review-naskah?status=ditolak" class="filter-pill {{ $status === 'ditolak' ? 'active' : '' }}">Ditolak</a>
        </div>

        <!-- Main Card Table -->
        <div class="table-card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>JUDUL NASKAH</th>
                            <th>PENULIS</th>
                            <th>STATUS</th>
                            <th>WAKTU</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="naskahTableBody">
                        @forelse($naskahs as $naskah)
                        <tr>
                            <td>
                                <div class="judul-wrapper">
                                    <span class="judul-naskah">{{ $naskah->judul }}</span>
                                    <span class="naskah-id">ID: MS-{{ str_pad($naskah->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="penulis-name">{{ $naskah->penuliss->first()->nama ?? 'Anonim' }}</span>
                            </td>
                            <td>
                                @php
                                    $statusClass = '';
                                    $statusLabel = $naskah->status;
                                    switch(strtolower($naskah->status)) {
                                        case 'disetujui':
                                            $statusClass = 'disetujui';
                                            break;
                                        case 'dalam peninjauan':
                                            $statusClass = 'peninjauan';
                                            $statusLabel = 'Peninjauan';
                                            break;
                                        case 'revisi':
                                            $statusClass = 'revisi';
                                            break;
                                        case 'ditolak':
                                            $statusClass = 'ditolak';
                                            break;
                                        default:
                                            $statusClass = 'revisi';
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td>
                                <div class="waktu-wrapper">
                                    <span class="waktu-text">{{ $naskah->created_at->format('d M Y') }}</span>
                                    <span class="waktu-jam">{{ $naskah->created_at->format('H:i') }}</span>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('tirta-jatik-pers.detail-review-naskah', $naskah->id) }}" class="btn-review">Review</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 24px;">Belum ada naskah.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer / Pagination -->
            <div class="table-footer">
                <span class="footer-text" id="footerText">
                    Menampilkan {{ $naskahs->firstItem() ?? 0 }}–{{ $naskahs->lastItem() ?? 0 }} dari {{ $naskahs->total() }} naskah
                </span>
                
                @if ($naskahs->hasPages())
                <div class="pagination-container">
                    @if ($naskahs->onFirstPage())
                        <span class="page-btn disabled"><i class="fa-solid fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $naskahs->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left"></i></a>
                    @endif

                    @foreach ($naskahs->getUrlRange(1, $naskahs->lastPage()) as $page => $url)
                        @if ($page == $naskahs->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($naskahs->hasMorePages())
                        <a href="{{ $naskahs->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right"></i></a>
                    @else
                        <span class="page-btn disabled"><i class="fa-solid fa-chevron-right"></i></span>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </main>

    
</div>
<script>
        // Sidebar collapse logic
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });
    </script>

    <script>
        // Toggle user dropdown
        const userToggle = document.getElementById('userToggle');
        const userDropdown = document.getElementById('userDropdown');
        if (userToggle && userDropdown) {
            userToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.style.display = userDropdown.style.display === 'flex' ? 'none' : 'flex';
            });
            document.addEventListener('click', () => {
                userDropdown.style.display = 'none';
            });
        }
    </script>

@endsection
