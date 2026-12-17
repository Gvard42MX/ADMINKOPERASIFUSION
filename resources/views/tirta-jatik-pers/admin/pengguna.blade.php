@extends('layouts.app')

@section('section_name', 'Tirta Jatik Pers — Pengguna')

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


        /* Custom Styles for Pengguna page */
        .tjp-shell .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            margin-bottom: 28px;
        }

        .tjp-shell .page-header h1 {
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .tjp-shell .page-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
            max-width: 600px;
            line-height: 1.5;
        }


        .tjp-shell .stats-card-main {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--primary);
            border-radius: 12px;
            padding: 16px 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            min-width: 240px;
        }

        .tjp-shell .stats-label {
            font-size: 0.6875rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .tjp-shell .stats-val-wrapper {
            display: flex;
            align-items: baseline;
            gap: 6px;
        }

        .tjp-shell .stats-value {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--text-primary);
        }

        .tjp-shell .stats-subtext {
            font-size: 0.8125rem;
            color: var(--text-muted);
            font-weight: 500;
        }


        .tjp-shell .table-card { 
            background: var(--bg-card); 
            border: 1px solid var(--border-color); 
            border-top: 2px solid var(--primary-dim); 
            border-radius: 16px; 
            padding: 24px; 
            box-shadow: 0 4px 20px rgba(0,0,0,.2); 
            position: relative; 
            overflow: hidden; 
            transition: transform .25s, box-shadow .25s; 
        }

        .tjp-shell .table-card::after { 
            content: ''; 
            position: absolute; 
            inset: 0; 
            border-radius: 16px; 
            background: linear-gradient(145deg, rgba(59, 195, 189, 0.03), transparent 60%); 
            pointer-events: none; 
        }

        .tjp-shell .table-card:hover { 
            transform: translateY(-4px); 
            border-top-color: var(--primary); 
            box-shadow: 0 12px 32px rgba(0,0,0,.3), 0 0 0 1px rgba(59, 195, 189, 0.1); 
        }


        /* Table */
        .tjp-shell .table-container { width: 100%; overflow-x: auto; }

        .tjp-shell table { width: 100%; border-collapse: collapse; text-align: left; }

        .tjp-shell th { 
            padding: 16px 24px; 
            font-size: .75rem; 
            color: var(--text-muted); 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            border-bottom: 1px solid var(--border-color); 
        }

        .tjp-shell td { 
            padding: 18px 24px; 
            border-bottom: 1px solid var(--border-light); 
            vertical-align: middle; 
            font-size: .875rem; 
        }

        .tjp-shell tr:last-child td { border-bottom: none; }

        .tjp-shell tr:hover td { background: rgba(255,255,255,0.01); }


        .tjp-shell .user-name {
            font-weight: 700;
            color: var(--text-primary);
        }

        .tjp-shell .user-email, .tjp-shell .user-phone {
            color: var(--text-secondary);
            font-weight: 500;
        }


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
            gap: 16px;
        }

        .tjp-shell .page-arrow {
            background: transparent;
            border: none;
            color: var(--primary);
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tjp-shell .page-arrow:hover:not(.disabled) {
            color: var(--primary-bright);
            transform: scale(1.2);
        }

        .tjp-shell .page-arrow.disabled {
            color: var(--text-muted);
            opacity: 0.3;
            cursor: not-allowed;
        }


        .tjp-shell .empty-state {
            padding: 40px;
            text-align: center;
            color: var(--text-muted);
            display: none;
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
            <form action="/tirta-jatik-pers/pengguna" method="GET" class="search-container">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" class="search-input" id="searchInput" placeholder="Cari nama, email, atau nomor HP..." value="{{ $search }}">
            </form>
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

        <!-- Header Section -->
        <div class="page-header">
            <div>
                <h1>Daftar Pengguna</h1>
                <p>Manajemen akses dan identitas pengguna sistem.</p>
            </div>
            <div class="stats-card-main">
                <span class="stats-label">Statistik Utama</span>
                <div class="stats-val-wrapper">
                    <span class="stats-value">{{ number_format($totalPengguna) }}</span>
                    <span class="stats-subtext">Total Pengguna</span>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-container">
                <table id="userTable">
                    <thead>
                        <tr>
                            <th style="width: 35%;">Nama Pengguna</th>
                            <th style="width: 35%;">Email</th>
                            <th style="width: 30%;">Nomor. HP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td><div class="user-name">{{ $user->name }}</div></td>
                            <td><div class="user-email">{{ $user->email }}</div></td>
                            <td><div class="user-phone">{{ $user->no_hp ?? '-' }}</div></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 24px;">Pengguna tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer / Pagination -->
            <div class="table-footer">
                <span class="footer-text">Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }}</span>
                @if ($users->hasPages())
                <div class="pagination-container">
                    @if ($users->onFirstPage())
                        <span class="page-arrow disabled" title="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" class="page-arrow" title="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
                    @endif

                    @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" class="page-arrow" title="Berikutnya"><i class="fa-solid fa-chevron-right"></i></a>
                    @else
                        <span class="page-arrow disabled" title="Berikutnya"><i class="fa-solid fa-chevron-right"></i></span>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </main>

    
</div>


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
