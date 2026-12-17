@extends('layouts.app')

@section('section_name', 'Tirta Jatik Pers — Detail Review Naskah')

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

        .tjp-shell .search-input { width:100%; padding:10px 14px 10px 38px; border:1px solid var(--border-color); background:rgba(18, 34, 45, 0.8); border-radius:10px; font-size:.875rem; outline:none; color:var(--text-primary); transition:border-color 0.2s, box-shadow 0.2s; }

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
        .tjp-shell .back-link { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.9rem; margin-top: 12px; transition: color 0.2s; }

        .tjp-shell .back-link:hover { color: var(--primary-bright); }

        
        .tjp-shell .title-bar { display: flex; justify-content: space-between; align-items: center; margin-top: 12px; margin-bottom: 28px; }

        .tjp-shell .page-title { font-size: 1.75rem; font-weight: 700; color: var(--text-primary); }

        
        .tjp-shell .status-badge-lg { 
            background: rgba(245, 158, 11, 0.1); 
            color: #FBBF24; 
            border: 1px solid rgba(245, 158, 11, 0.2); 
            padding: 8px 18px; 
            border-radius: 20px; 
            font-size: 0.825rem; 
            font-weight: 700; 
        }


        /* Detail Layout Split Columns */
        .tjp-shell .detail-layout { display: grid; grid-template-columns: 280px 1fr; gap: 36px; align-items: start; }


        /* Left Column Cover Style */
        .tjp-shell .cover-section { display: flex; flex-direction: column; gap: 12px; }

        .tjp-shell .label-muted { font-size: 0.725rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; }

        
        .tjp-shell .cover-card { 
            background: rgba(18, 34, 45, 0.7); 
            border: 1px solid var(--border-color); 
            border-radius: 20px; 
            padding: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .tjp-shell .cover-image { width: 100%; border-radius: 12px; object-fit: cover; aspect-ratio: 2 / 3; display: block; }


        /* Right Column Detail Form Styles */
        .tjp-shell .info-section { display: flex; flex-direction: column; gap: 24px; }

        .tjp-shell .info-item { display: flex; flex-direction: column; gap: 6px; }

        
        .tjp-shell .info-value-title { font-size: 1.5rem; font-weight: 700; color: var(--primary); }

        .tjp-shell .info-value-text { font-size: 0.95rem; font-weight: 500; color: var(--text-primary); }

        .tjp-shell .info-value-paragraph { font-size: 0.925rem; font-weight: 400; color: var(--text-secondary); line-height: 1.6; text-align: justify; }


        /* Naskah Download Card */
        .tjp-shell .naskah-card {
            background: rgba(18, 34, 45, 0.7);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: border-color 0.2s, background-color 0.2s;
        }

        .tjp-shell .naskah-card:hover {
            border-color: var(--primary);
            background: rgba(18, 34, 45, 0.9);
        }

        .tjp-shell .naskah-info { display: flex; align-items: center; gap: 16px; }

        .tjp-shell .naskah-icon-wrapper { 
            width: 44px; 
            height: 44px; 
            background: rgba(59, 195, 189, 0.1); 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 1.25rem; 
            color: var(--primary); 
        }

        .tjp-shell .naskah-name-group { display: flex; flex-direction: column; gap: 2px; }

        .tjp-shell .naskah-filename { font-weight: 600; font-size: 0.9rem; color: var(--text-primary); }

        .tjp-shell .naskah-meta { font-size: 0.775rem; color: var(--text-muted); font-weight: 500; }

        .tjp-shell .naskah-link { font-size: 1.15rem; color: var(--primary); cursor: pointer; transition: color 0.2s; text-decoration: none; }

        .tjp-shell .naskah-link:hover { color: var(--primary-bright); }


        /* Action Buttons Grid */
        .tjp-shell .actions-grid { display: grid; grid-template-columns: 1fr 1fr 1.2fr; gap: 16px; margin-top: 10px; }

        
        .tjp-shell .btn-action-lg {
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            border: 1px solid transparent;
        }


        .tjp-shell .btn-action-lg.tolak {
            background: rgba(239, 68, 68, 0.05);
            border-color: rgba(239, 68, 68, 0.3);
            color: #F87171;
        }

        .tjp-shell .btn-action-lg.tolak:hover {
            background: rgba(239, 68, 68, 0.12);
            border-color: #F87171;
            transform: translateY(-1px);
        }


        .tjp-shell .btn-action-lg.revisi {
            background: var(--bg-elevated);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .tjp-shell .btn-action-lg.revisi:hover {
            background: var(--bg-card-hover);
            border-color: var(--text-secondary);
            transform: translateY(-1px);
        }


        .tjp-shell .btn-action-lg.setujui {
            background: var(--primary);
            color: var(--bg-body);
            font-weight: 800;
        }

        .tjp-shell .btn-action-lg.setujui:hover {
            background: var(--primary-bright);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(59, 195, 189, 0.3);
        }


        /* Revision Notes Styles */
        .tjp-shell .catatan-label { color: var(--primary); font-size: 0.775rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; }

        
        .tjp-shell .textarea-revisi {
            width: 100%;
            height: 120px;
            background: rgba(17, 31, 42, 0.8);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px;
            color: var(--text-primary);
            font-size: 0.9rem;
            outline: none;
            resize: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            line-height: 1.5;
        }

        .tjp-shell .textarea-revisi::placeholder { color: var(--text-muted); }

        .tjp-shell .textarea-revisi:focus {
            border-color: var(--primary-dim);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }


        .tjp-shell .naskah-card {
            cursor: pointer;
        }


        /* Document Viewer Modal */
        .tjp-shell .doc-viewer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(10, 20, 28, 0.85);
            backdrop-filter: blur(8px);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .tjp-shell .doc-viewer-backdrop.show {
            display: flex;
            opacity: 1;
        }

        .tjp-shell .doc-viewer-container {
            width: 90%;
            max-width: 1000px;
            height: 90vh;
            background: var(--bg-sidebar);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transform: scale(0.95);
            transition: transform 0.3s ease;
        }

        .tjp-shell .doc-viewer-backdrop.show .doc-viewer-container {
            transform: scale(1);
        }

        .tjp-shell .doc-viewer-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(18, 34, 45, 0.8);
        }

        .tjp-shell .doc-viewer-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tjp-shell .doc-viewer-title i {
            color: var(--primary);
        }

        .tjp-shell .doc-viewer-controls {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .tjp-shell .control-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 1rem;
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .tjp-shell .control-btn:hover {
            background: var(--bg-card-hover);
            color: var(--primary);
        }

        .tjp-shell .zoom-text {
            font-size: 0.825rem;
            font-weight: 600;
            color: var(--text-muted);
            min-width: 48px;
            text-align: center;
        }

        .tjp-shell .doc-viewer-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tjp-shell .btn-close-viewer {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            background: rgba(239, 68, 68, 0.1);
            color: #F87171;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-shell .btn-close-viewer:hover {
            background: #F87171;
            color: var(--bg-body);
        }

        .tjp-shell .doc-viewer-body {
            flex: 1;
            background: #09131a;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            overflow: hidden;
        }

        /* Simulated Page Style */
        .tjp-shell .doc-page {
            width: 612px; /* Standard letter/A4 ratio width */
            min-height: 792px;
            background: #ffffff;
            color: #2D3748;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
            border-radius: 4px;
            padding: 54px 64px;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .tjp-shell .doc-page-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 8px;
            margin-bottom: 24px;
            font-size: 0.725rem;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
        }

        .tjp-shell .doc-page-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .tjp-shell .doc-page-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1A202C;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .tjp-shell .doc-page-subtitle {
            font-size: 1rem;
            font-weight: 700;
            color: #4A5568;
            margin-bottom: 8px;
        }

        .tjp-shell .doc-page-p {
            font-size: 0.85rem;
            line-height: 1.7;
            text-align: justify;
            margin-bottom: 8px;
        }

        .tjp-shell .doc-page-footer {
            margin-top: 24px;
            border-top: 1px solid #E2E8F0;
            padding-top: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.725rem;
            color: #718096;
            font-weight: 600;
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

        <!-- Back Link & Title Bar -->
        <a href="/admin/review-naskah" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        
        <div class="title-bar">
            <h1 class="page-title">Detail Review Naskah</h1>
            <span class="status-badge-lg">{{ $naskah->status }}</span>
        </div>

        <!-- Detail Layout Split Column -->
        <div class="detail-layout">
            
            <!-- Left Column: Book Cover -->
            <div class="cover-section">
                <span class="label-muted">Foto Cover</span>
                <div class="cover-card">
                    <img src="{{ $naskah->foto_sampul ? asset('storage/' . $naskah->foto_sampul) : 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=300&fit=crop&q=80' }}" alt="{{ $naskah->judul }} Cover" class="cover-image">
                </div>
            </div>

            <!-- Right Column: Info & Form Details -->
            <div class="info-section">
                
                <!-- Judul Buku -->
                <div class="info-item">
                    <span class="label-muted">Judul Buku</span>
                    <span class="info-value-title">{{ $naskah->judul }}</span>
                </div>

                <!-- Sub Judul -->
                <div class="info-item">
                    <span class="label-muted">Sub Judul</span>
                    <span class="info-value-text">{{ $naskah->sub_judul ?? '-' }}</span>
                </div>

                <!-- Nama Penulis -->
                <div class="info-item">
                    <span class="label-muted">Nama Penulis</span>
                    <span class="info-value-text">{{ $naskah->penuliss->pluck('nama')->implode(', ') ?: 'Anonim' }}</span>
                </div>

                <!-- Sinopsis -->
                <div class="info-item">
                    <span class="label-muted">Sinopsis</span>
                    <p class="info-value-paragraph">
                        {{ $naskah->sinopsis }}
                    </p>
                </div>

                <!-- File Naskah -->
                <div class="info-item">
                    <span class="label-muted">File Naskah</span>
                    @if($naskah->file_naskah)
                    <div class="naskah-card" onclick="window.open('{{ asset('storage/' . $naskah->file_naskah) }}', '_blank')">
                        <div class="naskah-info">
                            <div class="naskah-icon-wrapper">
                                <i class="fa-regular fa-file-pdf"></i>
                            </div>
                            <div class="naskah-name-group">
                                <span class="naskah-filename">{{ basename($naskah->file_naskah) }}</span>
                                <span class="naskah-meta">PDF • Klik untuk Membuka</span>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $naskah->file_naskah) }}" download class="naskah-link" title="Unduh File Naskah" onclick="event.stopPropagation();">
                            <i class="fa-solid fa-download"></i>
                        </a>
                    </div>
                    @else
                    <div style="color:var(--text-muted); font-style:italic;">File naskah tidak tersedia.</div>
                    @endif
                </div>

                <!-- Form untuk Update Status -->
                <form action="{{ route('tirta-jatik-pers.update-status', $naskah->id) }}" method="POST">
                    @csrf
                    
                    <!-- Action Buttons -->
                    <div class="actions-grid">
                        <button type="submit" name="action" value="tolak" class="btn-action-lg tolak" onclick="return confirm('Apakah Anda yakin ingin menolak naskah ini?')">
                            <i class="fa-solid fa-xmark"></i> Tolak
                        </button>
                        <button type="submit" name="action" value="revisi" class="btn-action-lg revisi">
                            <i class="fa-solid fa-list-check"></i> Revisi
                        </button>
                        <button type="submit" name="action" value="setujui" class="btn-action-lg setujui" onclick="return confirm('Apakah Anda yakin ingin menyetujui naskah ini?')">
                            <i class="fa-regular fa-circle-check"></i> Setujui
                        </button>
                    </div>

                    <!-- Catatan Revisi -->
                    <div class="info-item" style="margin-top: 20px;">
                        <span class="catatan-label">Catatan Revisi (Diperlukan jika status Revisi)</span>
                        <textarea name="catatan_revisi" class="textarea-revisi" placeholder="Tuliskan poin-poin perbaikan yang diperlukan...">{{ $naskah->catatan_revisi }}</textarea>
                    </div>
                </form>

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
