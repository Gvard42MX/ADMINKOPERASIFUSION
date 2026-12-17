@extends('layouts.app')

@section('section_name', 'Tirta Jatik Pers — Dashboard')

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


        /* Stats Grid */
        .tjp-shell .stats-grid { display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; margin-top: 10px; }

        
        .tjp-shell .stat-card { 
            background:var(--bg-card); 
            border:1px solid var(--border-color); 
            border-top:3px solid var(--primary-dim); 
            border-radius:18px; 
            padding:24px; 
            box-shadow:0 10px 25px rgba(0,0,0,0.2); 
            position:relative; 
            overflow:hidden; 
            transition:all 0.3s cubic-bezier(0.16, 1, 0.3, 1); 
        }

        .tjp-shell .stat-card::after { content:''; position:absolute; inset:0; border-radius:18px; background:linear-gradient(145deg, rgba(59, 195, 189, 0.05), transparent 60%); pointer-events:none; }

        .tjp-shell .stat-card:hover { 
            transform:translateY(-8px); 
            border-top-color:var(--primary); 
            box-shadow:0 20px 40px rgba(0,0,0,0.4), 0 0 0 1px rgba(59, 195, 189, 0.1); 
        }

        .tjp-shell .stat-main { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; }

        .tjp-shell .stat-title { font-size:.75rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; }

        .tjp-shell .stat-value { font-size:2rem; font-weight:800; color:var(--text-primary); letter-spacing:-0.5px; }

        .tjp-shell .stat-icon { width:46px; height:46px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem; transition: transform 0.3s; }

        .tjp-shell .stat-card:hover .stat-icon { transform: scale(1.1) rotate(5deg); }

        
        /* Stat Icon Themes */
        .tjp-shell .stat-icon.blue { background: rgba(59, 130, 246, 0.15); color: #60A5FA; box-shadow: 0 8px 20px rgba(59, 130, 246, 0.1); }

        .tjp-shell .stat-icon.purple { background: rgba(168, 85, 247, 0.15); color: #C084FC; box-shadow: 0 8px 20px rgba(168, 85, 247, 0.1); }

        .tjp-shell .stat-icon.green { background: rgba(16, 185, 129, 0.15); color: #34D399; box-shadow: 0 8px 20px rgba(16, 185, 129, 0.1); }

        .tjp-shell .stat-icon.orange { background: rgba(245, 158, 11, 0.15); color: #FBBF24; box-shadow: 0 8px 20px rgba(245, 158, 11, 0.1); }


        .tjp-shell .stat-badge-green { 
            background: rgba(16, 185, 129, 0.15); 
            color: #34D399; 
            font-size: 0.7rem; 
            font-weight: 700; 
            padding: 4px 10px; 
            border-radius: 12px; 
            border: 1px solid rgba(16, 185, 129, 0.2);
            display: inline-block;
        }


        .tjp-shell .stat-subtitle { font-size:.875rem; color:var(--text-secondary); margin-bottom:16px; font-weight: 500; }

        .tjp-shell .stat-link { font-size:.75rem; color:var(--primary-bright); text-decoration:none; font-weight:700; display:flex; align-items:center; gap:6px; transition:gap 0.2s; }

        .tjp-shell .stat-link:hover { gap:10px; }


        /* Bottom Layout */
        .tjp-shell .bottom-layout { display:grid; grid-template-columns: 2.2fr 1fr; gap:24px; margin-top:28px; }

        
        .tjp-shell .card { 
            background:var(--bg-card); 
            border:1px solid var(--border-color); 
            border-top:2px solid var(--primary-dim); 
            border-radius:20px; 
            padding:28px; 
            box-shadow:0 10px 30px rgba(0,0,0,0.2); 
            position:relative; 
            overflow:hidden;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .tjp-shell .card::after { content:''; position:absolute; inset:0; border-radius:20px; background:linear-gradient(145deg, rgba(59, 195, 189, 0.03), transparent 60%); pointer-events:none; }

        .tjp-shell .card:hover { 
            transform: translateY(-4px);
            border-top-color:var(--primary); 
            box-shadow: 0 12px 32px rgba(0,0,0,.3), 0 0 0 1px rgba(59, 195, 189, 0.1); 
        }


        .tjp-shell .card-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }

        .tjp-shell .card-title { font-size:1.15rem; font-weight:700; color:var(--text-primary); }

        .tjp-shell .link-teal { font-size:.85rem; color:var(--primary-bright); text-decoration:none; font-weight:600; transition: opacity 0.2s; }

        .tjp-shell .link-teal:hover { opacity: 0.8; }


        /* Table Components */
        .tjp-shell .table-container { width:100%; overflow-x:auto; }

        .tjp-shell table { width:100%; border-collapse:collapse; }

        .tjp-shell th { text-align:left; padding:0 0 16px; font-size:.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.8px; border-bottom:1px solid var(--border-color); }

        .tjp-shell td { padding:18px 0; border-bottom:1px solid var(--border-light); vertical-align:middle; }

        .tjp-shell tr:last-child td { border-bottom:none; }

        
        .tjp-shell .judul-naskah { font-weight:600; font-size:.9rem; color:var(--text-primary); line-height: 1.4; }

        .tjp-shell .penulis-name { font-size:.875rem; color:var(--text-secondary); font-weight: 500; }

        
        /* Status Badges */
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

        .tjp-shell .status-badge.revisi { background: rgba(156, 163, 175, 0.15); color: #9CA3AF; }

        .tjp-shell .status-badge.revisi::before { background: #9CA3AF; }

        .tjp-shell .status-badge.ditolak { background: rgba(239, 68, 68, 0.12); color: #F87171; }

        .tjp-shell .status-badge.ditolak::before { background: #F87171; }

        
        .tjp-shell .waktu-text { font-size:.825rem; color:var(--text-muted); font-weight: 500; }

        
        /* Action Button */
        .tjp-shell .btn-review { 
            background: var(--primary); 
            color: var(--bg-body); 
            border: none;
            border-radius: 20px;
            padding: 6px 16px;
            font-size: 0.8rem;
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


        /* User List Components */
        .tjp-shell .user-list { display: flex; flex-direction: column; gap: 14px; }

        .tjp-shell .user-item { display: flex; align-items: center; justify-content: space-between; padding: 6px 0; }

        .tjp-shell .user-info { display: flex; align-items: center; gap: 12px; }

        .tjp-shell .user-avatar-sm { 
            width: 38px; 
            height: 38px; 
            border-radius: 50%; 
            overflow: hidden; 
            background: var(--bg-elevated); 
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--primary);
            font-size: 0.9rem;
        }

        .tjp-shell .user-avatar-sm img { width: 100%; height: 100%; object-fit: cover; }

        
        .tjp-shell .user-name { font-size: 0.9rem; font-weight: 600; color: var(--text-primary); }

        
        .tjp-shell .btn-outline-users {
            width: 100%;
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            border-radius: 12px;
            padding: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 16px;
        }

        .tjp-shell .btn-outline-users:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-glow);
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


        .tjp-shell .btn-top-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: var(--primary-tint);
            border: 1px solid rgba(9, 80, 159, 0.2);
            border-radius: 12px;
            color: var(--primary);
            text-decoration: none;
            font-size: 0.825rem;
            font-weight: 600;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .tjp-shell .btn-top-home:hover {
            background: var(--primary);
            color: #FFFFFF;
            border-color: var(--primary);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(9, 80, 159, 0.25);
        }

        @media (max-width: 640px) {

            .tjp-shell .btn-top-home span { display: none; }

            .tjp-shell .btn-top-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: var(--primary-tint);
            border: 1px solid rgba(9, 80, 159, 0.2);
            border-radius: 12px;
            color: var(--primary);
            text-decoration: none;
            font-size: 0.825rem;
            font-weight: 600;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        
}



</style>
<div class="tjp-shell">
<main class="main-content" id="mainContent">
        <header class="top-header">
            <div class="search-container">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" class="search-input" id="searchInput" placeholder="Cari naskah atau ISBN...">
            </div>
            <div style="display: flex; align-items: center; gap: 12px;">
                <a href="{{ route('tirta-jatik-pers.katalog') }}" class="btn-top-home" title="Kembali ke Halaman Utama / Katalog">
                    <i class="fa-solid fa-house"></i>
                    <span>Halaman Utama</span>
                </a>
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
                            <a href="{{ route('tirta-jatik-pers.katalog') }}" class="user-dropdown-item"><i class="fa-solid fa-house"></i><span>Halaman Utama</span></a>
                            <a href="/profile" class="user-dropdown-item"><i class="fa-regular fa-user"></i><span>Profil Saya</span></a>
                            <div class="user-dropdown-divider"></div>
                            <a href="#" class="user-dropdown-item logout" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();"><i class="fa-solid fa-arrow-right-from-bracket"></i><span>Keluar</span></a>
                        </div>
                    </div>
                    <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>

        </header>

        <!-- Stats Grid -->
        <section class="stats-grid">
            <!-- Total Naskah Terupload -->
            <div class="stat-card">
                <div class="stat-main">
                    <div>
                        <div class="stat-title">Total Naskah</div>
                        <div class="stat-value">{{ number_format($totalNaskah) }}</div>
                    </div>
                    <div class="stat-icon blue"><i class="fa-regular fa-file-lines"></i></div>
                </div>
                <div class="stat-subtitle">Total naskah yang diupload</div>
                <a href="/admin/review-naskah" class="stat-link">Lihat Detail <i class="fa-solid fa-arrow-right" style="font-size:.7rem"></i></a>
            </div>
            
            <!-- Total Pengguna -->
            <div class="stat-card">
                <div class="stat-main">
                    <div>
                        <div class="stat-title">Total Pengguna</div>
                        <div class="stat-value">{{ number_format($totalPengguna) }}</div>
                    </div>
                    <div class="stat-icon purple"><i class="fa-solid fa-users"></i></div>
                </div>
                <div class="stat-subtitle">Total pengguna terdaftar</div>
                <a href="/tirta-jatik-pers/pengguna" class="stat-link">Lihat Detail <i class="fa-solid fa-arrow-right" style="font-size:.7rem"></i></a>
            </div>
            
            <!-- Naskah Disetujui -->
            <div class="stat-card">
                <div class="stat-main">
                    <div>
                        <div class="stat-title">Naskah Disetujui</div>
                        <div class="stat-value">{{ number_format($naskahDisetujui) }}</div>
                    </div>
                    <div class="stat-icon green"><i class="fa-regular fa-circle-check"></i></div>
                </div>
                <div class="stat-subtitle">Naskah telah disetujui</div>
                <a href="/admin/review-naskah?status=disetujui" class="stat-link">Lihat Detail <i class="fa-solid fa-arrow-right" style="font-size:.7rem"></i></a>
            </div>
            
            <!-- Dalam Peninjauan -->
            <div class="stat-card">
                <div class="stat-main">
                    <div>
                        <div class="stat-title">Dalam Peninjauan</div>
                        <div class="stat-value">{{ number_format($dalamPeninjauan) }}</div>
                    </div>
                    <div class="stat-icon orange"><i class="fa-solid fa-hourglass-half"></i></div>
                </div>
                <div class="stat-subtitle">Naskah dalam peninjauan</div>
                <a href="/admin/review-naskah?status=peninjauan" class="stat-link">Lihat Detail <i class="fa-solid fa-arrow-right" style="font-size:.7rem"></i></a>
            </div>
        </section>

        <!-- Bottom Layout -->
        <section class="bottom-layout">
            <!-- Review Naskah Card -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Review Naskah</h2>
                    <a href="/admin/review-naskah" class="link-teal">Lihat Semua</a>
                </div>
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
                        <tbody>
                            @forelse($naskahTerbaru as $naskah)
                            <tr>
                                <td>
                                    <div class="judul-naskah">{{ $naskah->judul }}</div>
                                    @if($naskah->sub_judul)
                                    <div style="font-size:0.75rem; color:var(--text-muted);">{{ $naskah->sub_judul }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="penulis-name">{{ $naskah->penuliss->first()->nama ?? 'Anonim' }}</div>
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
                                    <span class="waktu-text">{{ $naskah->created_at->format('d M Y') }}</span>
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
            </div>

            <!-- Pengguna Card -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Pengguna</h2>
                </div>
                <div class="user-list">
                    @forelse($usersTerbaru as $user)
                    <div class="user-item">
                        <div class="user-info">
                            <div class="user-avatar-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="user-name">{{ $user->name }}</span>
                        </div>
                    </div>
                    @empty
                    <div style="color: var(--text-muted); padding: 12px; text-align: center;">Belum ada pengguna.</div>
                    @endforelse
                </div>
                <button class="btn-outline-users" onclick="window.location.href='/tirta-jatik-pers/pengguna'">Lihat Semua Pengguna</button>
            </div>
        </section>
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
