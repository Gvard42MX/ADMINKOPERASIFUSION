@extends('layouts.app')

@section('section_name', 'Tirta Jatik Pers — Buku Terbit')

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


        /* Custom Styles for Buku Terbit page */
        .tjp-shell .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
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

        .tjp-shell .action-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .tjp-shell .btn-filter {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: 1px solid var(--border-color);
            background: rgba(27, 43, 56, 0.5);
            color: var(--text-secondary);
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-shell .btn-filter:hover {
            background: var(--bg-card);
            border-color: var(--primary);
            color: var(--primary);
        }

        .tjp-shell .btn-export {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: none;
            background: var(--primary);
            color: #ffffff;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-shell .btn-export:hover {
            background: var(--primary-bright);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        .tjp-shell .dropdown {
            position: relative;
            display: inline-block;
        }

        .tjp-shell .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: var(--bg-elevated);
            min-width: 200px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            z-index: 10;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            overflow: hidden;
            margin-top: 8px;
        }

        .tjp-shell .dropdown-content a {
            color: var(--text-secondary);
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            font-size: 0.875rem;
            transition: background 0.2s, color 0.2s;
        }

        .tjp-shell .dropdown-content a:hover {
            background-color: var(--bg-card-hover);
            color: var(--primary);
        }

        .tjp-shell .dropdown-content.show { 
            display: block; 
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .tjp-shell .card { 
            background: var(--bg-card); 
            border: 1px solid var(--border-color); 
            border-top: 2px solid var(--primary-dim); 
            border-radius: 14px; 
            padding: 24px; 
            box-shadow: 0 4px 20px rgba(0,0,0,.2); 
            position: relative; 
            overflow: hidden; 
            transition: transform .25s, box-shadow .25s; 
        }

        .tjp-shell .card::after { 
            content: ''; 
            position: absolute; 
            inset: 0; 
            border-radius: 14px; 
            background: linear-gradient(145deg, rgba(59, 195, 189, 0.03), transparent 60%); 
            pointer-events: none; 
        }

        .tjp-shell .card:hover { 
            transform: translateY(-4px); 
            border-top-color: var(--primary); 
            box-shadow: 0 12px 32px rgba(0,0,0,.3), 0 0 0 1px rgba(59, 195, 189, 0.1); 
        }


        /* Table */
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


        .tjp-shell .judul-naskah-terbit {
            font-weight: 600;
            font-size: .875rem;
            color: var(--text-primary);
        }

        .tjp-shell .penulis-naskah-terbit, .tjp-shell .waktu-naskah-terbit {
            font-size: .875rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .tjp-shell .isbn-naskah-terbit {
            font-weight: 600;
            font-size: .875rem;
            color: var(--text-primary);
        }


        .tjp-shell .action-btn { 
            width: 36px; 
            height: 36px; 
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            border-radius: 10px; 
            background: rgba(59, 195, 189, .1); 
            color: var(--primary); 
            text-decoration: none; 
            font-size: .875rem; 
            transition: all .2s; 
        }

        .tjp-shell .action-btn:hover { 
            background: var(--primary); 
            color: #ffffff; 
            transform: translateY(-2px); 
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


        /* Page Header & CRUD Controls */
        .tjp-shell .page-header { display:flex; align-items:center; justify-content:space-between; margin:8px 0 24px; flex-wrap:wrap; gap:16px; }

        .tjp-shell .page-title h1 { font-size:1.65rem; font-weight:800; color:var(--text-primary); letter-spacing:-0.4px; }

        .tjp-shell .page-title p { font-size:0.875rem; color:var(--text-muted); margin-top:4px; }

        .tjp-shell .header-controls { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }

        .tjp-shell .btn-add-book { display:inline-flex; align-items:center; gap:8px; padding:10px 18px; border:none; background:linear-gradient(135deg, var(--primary-bright), var(--primary)); color:#ffffff; border-radius:10px; font-size:0.875rem; font-weight:700; cursor:pointer; transition:all 0.2s; box-shadow:0 4px 12px rgba(9, 80, 159, 0.25); }

        .tjp-shell .btn-add-book:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(9, 80, 159, 0.35); }


        .tjp-shell .alert-status { background:#F0FDF4; border:1px solid #BBF7D0; color:#166534; padding:12px 18px; border-radius:12px; margin-bottom:20px; display:flex; align-items:center; gap:10px; font-weight:600; font-size:0.875rem; }

        .tjp-shell .alert-error { background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:12px 18px; border-radius:12px; margin-bottom:20px; font-size:0.875rem; }


        .tjp-shell .book-cell { display:flex; align-items:center; gap:12px; }

        .tjp-shell .book-thumb { width:42px; height:56px; border-radius:8px; object-fit:cover; border:1px solid var(--border-color); background:var(--bg-elevated); flex-shrink:0; }

        .tjp-shell .book-thumb-placeholder { width:42px; height:56px; border-radius:8px; border:1px solid var(--border-color); background:var(--primary-tint); color:var(--primary); display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0; }

        .tjp-shell .book-sub { font-size:0.78rem; color:var(--text-muted); margin-top:2px; }

        .tjp-shell .isbn-pill { display:inline-flex; align-items:center; padding:4px 10px; border-radius:8px; background:var(--primary-tint); color:var(--primary); font-family:monospace; font-size:0.8rem; font-weight:700; }

        .tjp-shell .pdf-badge { display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:700; text-decoration:none; }

        .tjp-shell .pdf-badge.available { background:#F0FDF4; color:#1F9B4A; border:1px solid #BBF7D0; }

        .tjp-shell .pdf-badge.missing { background:var(--bg-elevated); color:var(--text-muted); }


        .tjp-shell .action-group { display:flex; align-items:center; gap:8px; }

        .tjp-shell .btn-edit-row { width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center; border-radius:9px; border:1px solid var(--border-color); background:#FFFFFF; color:var(--primary); cursor:pointer; transition:all 0.2s; }

        .tjp-shell .btn-edit-row:hover { background:var(--primary); color:#FFFFFF; border-color:var(--primary); }

        .tjp-shell .btn-delete-row { width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center; border-radius:9px; border:1px solid #FECACA; background:#FEF2F2; color:#EF4444; cursor:pointer; transition:all 0.2s; }

        .tjp-shell .btn-delete-row:hover { background:#EF4444; color:#FFFFFF; border-color:#EF4444; }


        /* Modal */
        .tjp-shell .crud-modal { position:fixed; inset:0; background:rgba(15, 23, 42, 0.55); backdrop-filter:blur(5px); display:none; align-items:center; justify-content:center; z-index:1200; padding:20px; }

        .tjp-shell .crud-modal.active { display:flex; }

        .tjp-shell .crud-modal-content { background:#FFFFFF; border:1px solid var(--border-color); border-radius:18px; width:100%; max-width:600px; max-height:90vh; overflow-y:auto; padding:28px; position:relative; box-shadow:0 24px 60px rgba(15, 23, 42, 0.18); animation:dropdownFadeIn 0.2s ease-out; }

        .tjp-shell .crud-modal-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid var(--border-color); }

        .tjp-shell .crud-modal-header h3 { font-size:1.2rem; font-weight:700; color:var(--text-primary); display:flex; align-items:center; gap:10px; }

        .tjp-shell .crud-modal-close { width:34px; height:34px; border-radius:10px; border:1px solid var(--border-color); background:var(--bg-elevated); color:var(--text-secondary); cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:1rem; }

        .tjp-shell .crud-modal-close:hover { background:#FEF2F2; color:#EF4444; border-color:#FECACA; }

        .tjp-shell .form-group { margin-bottom:16px; }

        .tjp-shell .form-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }

        .tjp-shell .form-label { display:block; font-size:0.82rem; font-weight:600; color:var(--text-secondary); margin-bottom:6px; }

        .tjp-shell .form-control { width:100%; padding:10px 14px; border:1px solid var(--border-color); background:#FFFFFF; border-radius:10px; font-size:0.875rem; color:var(--text-primary); outline:none; transition:border-color 0.2s, box-shadow 0.2s; font-family:inherit; }

        .tjp-shell .form-control:focus { border-color:var(--primary); box-shadow:0 0 0 3px var(--primary-glow); }

        .tjp-shell textarea.form-control { min-height:92px; resize:vertical; }

        .tjp-shell .form-hint { font-size:0.75rem; color:var(--text-muted); margin-top:4px; display:block; }

        .tjp-shell .crud-modal-footer { display:flex; justify-content:flex-end; gap:10px; margin-top:22px; padding-top:16px; border-top:1px solid var(--border-color); }

        .tjp-shell .btn-cancel { padding:10px 18px; border-radius:10px; border:1px solid var(--border-color); background:#FFFFFF; color:var(--text-secondary); font-weight:600; cursor:pointer; }

        .tjp-shell .btn-submit { padding:10px 20px; border-radius:10px; border:none; background:linear-gradient(135deg, var(--primary-bright), var(--primary)); color:#FFFFFF; font-weight:700; cursor:pointer; box-shadow:0 4px 12px rgba(9, 80, 159, 0.25); }



</style>
<div class="tjp-shell">
<main class="main-content" id="mainContent">
        <header class="top-header">
            <form action="{{ route('tirta-jatik-pers.buku-terbit') }}" method="GET" class="search-container">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="text" name="search" class="search-input" id="searchInput" placeholder="Cari judul, penulis, atau ISBN..." value="{{ $search ?? '' }}">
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

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <h1>Daftar Buku Terbit</h1>
                <p>Kelola katalog buku terbit ber-ISBN, sampul, dan file naskah PDF.</p>
            </div>
            <div class="header-controls">
                <div class="dropdown">
                    <button type="button" class="btn-filter" id="filterBtn">
                        <i class="fa-solid fa-arrow-up-wide-short"></i>
                        <span>{{ $sort === 'oldest' ? 'Terlama' : 'Terbaru' }}</span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 0.75rem;"></i>
                    </button>
                    <div class="dropdown-content" id="filterDropdown">
                        <a href="{{ route('tirta-jatik-pers.buku-terbit', ['sort' => 'newest', 'search' => $search ?? null]) }}">Urutkan: Terbaru</a>
                        <a href="{{ route('tirta-jatik-pers.buku-terbit', ['sort' => 'oldest', 'search' => $search ?? null]) }}">Urutkan: Terlama</a>
                    </div>
                </div>
                <button type="button" class="btn-add-book" onclick="openAddModal()">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Buku</span>
                </button>
            </div>
        </div>

        @if(session('status'))
            <div class="alert-status">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin-left:18px; margin-top:4px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Table Card -->
        <div class="card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 30%;">Judul Buku</th>
                            <th style="width: 20%;">Nama Penulis</th>
                            <th style="width: 15%;">Waktu Terbit</th>
                            <th style="width: 15%;">Kode ISBN</th>
                            <th style="width: 10%;">Naskah PDF</th>
                            <th style="width: 10%; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($naskahs as $naskah)
                        @php
                            $penulisList = $naskah->penuliss->pluck('nama')->implode(', ');
                        @endphp
                        <tr>
                            <td>
                                <div class="book-cell">
                                    @if($naskah->foto_sampul)
                                        <img src="{{ asset('storage/' . $naskah->foto_sampul) }}" alt="{{ $naskah->judul }}" class="book-thumb">
                                    @else
                                        <div class="book-thumb-placeholder"><i class="fa-solid fa-book"></i></div>
                                    @endif
                                    <div>
                                        <div class="judul-naskah-terbit">{{ $naskah->judul }}</div>
                                        @if($naskah->sub_judul)
                                            <div class="book-sub">{{ $naskah->sub_judul }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="penulis-naskah-terbit">{{ $penulisList ?: 'Anonim' }}</div>
                            </td>
                            <td>
                                <div class="waktu-naskah-terbit">{{ $naskah->updated_at->format('d M Y, H:i') }}</div>
                            </td>
                            <td>
                                <span class="isbn-pill">{{ $naskah->isbn ?: '-' }}</span>
                            </td>
                            <td>
                                @if($naskah->file_naskah)
                                    <a href="{{ asset('storage/' . $naskah->file_naskah) }}" target="_blank" class="pdf-badge available" title="Lihat PDF">
                                        <i class="fa-solid fa-file-pdf"></i> PDF
                                    </a>
                                @else
                                    <span class="pdf-badge missing">-</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="action-group" style="justify-content: flex-end;">
                                    <button type="button"
                                        class="btn-edit-row"
                                        title="Edit Buku"
                                        data-id="{{ $naskah->id }}"
                                        data-judul="{{ $naskah->judul }}"
                                        data-sub_judul="{{ $naskah->sub_judul }}"
                                        data-penulis="{{ $penulisList }}"
                                        data-isbn="{{ $naskah->isbn }}"
                                        data-sinopsis="{{ $naskah->sinopsis }}"
                                        onclick="openEditModal(this)">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form action="{{ route('tirta-jatik-pers.buku-terbit.delete', $naskah->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus buku terbit &quot;{{ addslashes($naskah->judul) }}&quot;?')">
                                        @csrf
                                        <button type="submit" class="btn-delete-row" title="Hapus Buku">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 28px;">Belum ada buku terbit.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer / Pagination -->
            <div class="table-footer">
                <span class="footer-text">Menampilkan {{ $naskahs->firstItem() ?? 0 }}–{{ $naskahs->lastItem() ?? 0 }} dari {{ $naskahs->total() }} naskah</span>
                @if ($naskahs->hasPages())
                <div class="pagination-container">
                    @if ($naskahs->onFirstPage())
                        <span class="page-btn disabled" title="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $naskahs->previousPageUrl() }}" class="page-btn" title="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
                    @endif

                    @foreach ($naskahs->getUrlRange(1, $naskahs->lastPage()) as $page => $url)
                        @if ($page == $naskahs->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($naskahs->hasMorePages())
                        <a href="{{ $naskahs->nextPageUrl() }}" class="page-btn" title="Berikutnya"><i class="fa-solid fa-chevron-right"></i></a>
                    @else
                        <span class="page-btn disabled" title="Berikutnya"><i class="fa-solid fa-chevron-right"></i></span>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Modal Tambah Buku -->
    <div class="crud-modal" id="addBookModal">
        <div class="crud-modal-content">
            <div class="crud-modal-header">
                <h3><i class="fa-solid fa-book-medical" style="color:var(--primary);"></i> Tambah Buku Terbit</h3>
                <button type="button" class="crud-modal-close" onclick="closeModal('addBookModal')"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form action="{{ route('tirta-jatik-pers.buku-terbit.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Judul Buku *</label>
                    <input type="text" name="judul" class="form-control" required placeholder="Contoh: Pengantar Hidrologi Terapan">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Sub Judul</label>
                        <input type="text" name="sub_judul" class="form-control" placeholder="Opsional">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kode ISBN</label>
                        <input type="text" name="isbn" class="form-control" placeholder="Kosongkan untuk generate otomatis">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Penulis *</label>
                    <input type="text" name="penulis_nama" class="form-control" required placeholder="Pisahkan dengan koma jika lebih dari satu">
                </div>
                <div class="form-group">
                    <label class="form-label">Sinopsis</label>
                    <textarea name="sinopsis" class="form-control" placeholder="Ringkasan isi buku..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Foto Sampul</label>
                        <input type="file" name="foto_sampul" class="form-control" accept="image/*">
                        <span class="form-hint">JPG, PNG, WEBP (maks. 4MB)</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">File Naskah (PDF)</label>
                        <input type="file" name="file_naskah" class="form-control" accept="application/pdf">
                        <span class="form-hint">Format PDF (maks. 20MB)</span>
                    </div>
                </div>
                <div class="crud-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('addBookModal')">Batal</button>
                    <button type="submit" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Buku -->
    <div class="crud-modal" id="editBookModal">
        <div class="crud-modal-content">
            <div class="crud-modal-header">
                <h3><i class="fa-solid fa-pen-to-square" style="color:var(--primary);"></i> Edit Buku Terbit</h3>
                <button type="button" class="crud-modal-close" onclick="closeModal('editBookModal')"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form id="editBookForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Judul Buku *</label>
                    <input type="text" name="judul" id="editJudul" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Sub Judul</label>
                        <input type="text" name="sub_judul" id="editSubJudul" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kode ISBN</label>
                        <input type="text" name="isbn" id="editIsbn" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Penulis *</label>
                    <input type="text" name="penulis_nama" id="editPenulis" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Sinopsis</label>
                    <textarea name="sinopsis" id="editSinopsis" class="form-control"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Ganti Foto Sampul</label>
                        <input type="file" name="foto_sampul" class="form-control" accept="image/*">
                        <span class="form-hint">Biarkan kosong jika tidak diubah</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ganti File Naskah (PDF)</label>
                        <input type="file" name="file_naskah" class="form-control" accept="application/pdf">
                        <span class="form-hint">Biarkan kosong jika tidak diubah</span>
                    </div>
                </div>
                <div class="crud-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('editBookModal')">Batal</button>
                    <button type="submit" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Perbarui Buku</button>
                </div>
            </form>
        </div>
    </div>

    
</div>
<script>
        function openAddModal() {
            document.getElementById('addBookModal').classList.add('active');
        }

        function openEditModal(btn) {
            const id = btn.dataset.id;
            document.getElementById('editBookForm').action = `/tirta-jatik-pers/buku-terbit/${id}/update`;
            document.getElementById('editJudul').value = btn.dataset.judul || '';
            document.getElementById('editSubJudul').value = btn.dataset.sub_judul || '';
            document.getElementById('editPenulis').value = btn.dataset.penulis || '';
            document.getElementById('editIsbn').value = btn.dataset.isbn || '';
            document.getElementById('editSinopsis').value = btn.dataset.sinopsis || '';
            document.getElementById('editBookModal').classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        window.addEventListener('click', (e) => {
            if (e.target.classList.contains('crud-modal')) {
                e.target.classList.remove('active');
            }
        });

        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        // Dropdown toggle
        const filterBtn = document.getElementById('filterBtn');
        const filterDropdown = document.getElementById('filterDropdown');
        
        filterBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            filterDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        window.addEventListener('click', (e) => {
            if (!e.target.closest('.dropdown')) {
                if (filterDropdown.classList.contains('show')) {
                    filterDropdown.classList.remove('show');
                }
            }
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
