@extends('layouts.app')

@section('section_name', 'Tirta Jatik Pers — Kelola Langganan')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>

.tjp-shell { font-family: 'Inter', sans-serif; color: var(--text-primary, #0F172A); }


        .tjp-shell {
            --primary: #09509F;
            --primary-bright: #1D70D0;
            --primary-dim: #05336B;
            --primary-glow: rgba(9, 80, 159, 0.16);
            --primary-tint: #EFF6FF;
            --bg-body: #F8FAFC;
            --bg-sidebar: #FFFFFF;
            --bg-card: #FFFFFF;
            --bg-card-hover: #F8FAFC;
            --bg-elevated: #F1F5F9;
            --border-color: #E2E8F0;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-muted: #94A3B8;
            --accent-gold: #FBBC00;
            --accent-green: #1F9B4A;
            --accent-red: #E7332A;
            --sidebar-width: 260px;
        }

/* Sidebar */

        /* Main Content */
        .tjp-shell .main-content { margin-left: 0; width: 100%; max-width: 100%; flex:1; display:flex; flex-direction:column; min-width:0; }

        .tjp-shell .top-header { height:74px; border-bottom:1px solid var(--border-color); display:flex; align-items:center; justify-content:space-between; padding:0 32px; background:#FFFFFF; }

        .tjp-shell .content-area { padding:32px; max-width:1240px; width:100%; margin:0 auto; }


        /* Header Row */
        .tjp-shell .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; flex-wrap:wrap; gap:16px; }

        .tjp-shell .page-title h1 { font-size:1.6rem; font-weight:700; color:var(--text-primary); display:flex; align-items:center; gap:12px; }

        .tjp-shell .page-title p { font-size:0.875rem; color:var(--text-muted); margin-top:4px; }

        .tjp-shell .header-actions { display:flex; align-items:center; gap:12px; }

        .tjp-shell .btn-add { background:linear-gradient(135deg, var(--primary-bright), var(--primary)); color:#fff; padding:10px 18px; border-radius:10px; text-decoration:none; font-weight:600; display:inline-flex; align-items:center; gap:8px; border:none; cursor:pointer; box-shadow:0 4px 12px rgba(9, 80, 159, 0.25); transition:all 0.2s; font-size:0.875rem; }

        .tjp-shell .btn-add:hover { transform:translateY(-1px); }

        .tjp-shell .btn-add-secondary { background:var(--accent-gold-tint, #FFFBEB); color:#D97706; border:1px solid rgba(251, 188, 0, 0.35); padding:10px 18px; border-radius:10px; text-decoration:none; font-weight:600; display:inline-flex; align-items:center; gap:8px; cursor:pointer; transition:all 0.2s; font-size:0.875rem; }

        .tjp-shell .btn-add-secondary:hover { background:rgba(251, 188, 0, 0.25); }


        /* Stats Grid */
        .tjp-shell .stats-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:18px; margin-bottom:32px; }

        .tjp-shell .stat-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:14px; padding:20px; display:flex; align-items:center; gap:16px; box-shadow:0 4px 20px rgba(0,0,0,0.04); }

        .tjp-shell .stat-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.35rem; }

        .tjp-shell .stat-info h4 { font-size:0.8rem; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:4px; font-weight:600; }

        .tjp-shell .stat-info .stat-val { font-size:1.55rem; font-weight:800; color:var(--text-primary); font-family:'Outfit', sans-serif; }


        /* Section Cards */
        .tjp-shell .section-box { background:var(--bg-card); border:1px solid var(--border-color); border-radius:18px; padding:24px; margin-bottom:32px; box-shadow:0 4px 20px rgba(0,0,0,0.04); }

        .tjp-shell .section-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:12px; }

        .tjp-shell .section-title { font-size:1.2rem; font-weight:700; color:var(--text-primary); display:flex; align-items:center; gap:10px; }

        .tjp-shell .section-subtitle { font-size:0.84rem; color:var(--text-muted); margin-top:2px; }


        /* Plans Grid */
        .tjp-shell .plans-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:20px; }

        .tjp-shell .plan-card { background:#FFFFFF; border:1px solid var(--border-color); border-radius:16px; padding:24px; display:flex; flex-direction:column; justify-content:space-between; position:relative; transition:all 0.2s ease; box-shadow:0 4px 20px rgba(0,0,0,0.04); }

        .tjp-shell .plan-card:hover { border-color:var(--primary); transform:translateY(-3px); box-shadow:0 12px 30px rgba(9, 80, 159, 0.1); }

        .tjp-shell .plan-card-header { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:14px; }

        .tjp-shell .plan-name { font-size:1.15rem; font-weight:700; color:var(--text-primary); }

        .tjp-shell .plan-duration-badge { display:inline-flex; align-items:center; gap:5px; background:var(--primary-tint); border:1px solid rgba(9, 80, 159, 0.25); color:var(--primary); padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:700; }

        .tjp-shell .plan-price { font-family:'Outfit', sans-serif; font-size:1.9rem; font-weight:800; color:var(--primary); margin-bottom:8px; }

        .tjp-shell .plan-price span { font-size:0.85rem; color:var(--text-muted); font-weight:500; font-family:'Plus Jakarta Sans', sans-serif; }

        .tjp-shell .plan-desc { font-size:0.85rem; color:var(--text-secondary); line-height:1.5; margin-bottom:16px; }

        .tjp-shell .plan-features { list-style:none; margin-bottom:20px; display:flex; flex-direction:column; gap:8px; border-top:1px solid var(--border-color); padding-top:14px; }

        .tjp-shell .plan-features li { display:flex; align-items:center; gap:9px; font-size:0.825rem; color:var(--text-secondary); }

        .tjp-shell .plan-features li i { color:var(--accent-green); font-size:0.85rem; }

        .tjp-shell .plan-card-footer { display:flex; align-items:center; justify-content:space-between; border-top:1px solid var(--border-color); padding-top:14px; }

        .tjp-shell .badge-status { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:700; }

        .tjp-shell .badge-status.active { background:#F0FDF4; color:#166534; border:1px solid #BBF7D0; }

        .tjp-shell .badge-status.inactive { background:#FEF2F2; color:#991B1B; border:1px solid #FECACA; }

        .tjp-shell .plan-btn-group { display:flex; gap:8px; }

        .tjp-shell .btn-table-action { background:#FFFFFF; border:1px solid var(--border-color); color:var(--text-primary); padding:6px 12px; border-radius:8px; font-size:0.8rem; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:6px; transition:all 0.2s; }

        .tjp-shell .btn-table-action:hover { background:var(--primary-tint); color:var(--primary); border-color:var(--primary); }

        .tjp-shell .btn-table-delete { background:#FEF2F2; border:1px solid #FECACA; color:#EF4444; }

        .tjp-shell .btn-table-delete:hover { background:rgba(239, 68, 68, 0.2); }


        /* Members Table */
        .tjp-shell .table-responsive { overflow-x:auto; }

        .tjp-shell .custom-table { width:100%; border-collapse:collapse; font-size:0.875rem; }

        .tjp-shell .custom-table th { background:var(--bg-elevated); padding:12px 16px; text-align:left; font-weight:600; color:var(--text-muted); font-size:0.78rem; text-transform:uppercase; letter-spacing:0.6px; border-bottom:1px solid var(--border-color); }

        .tjp-shell .custom-table td { padding:14px 16px; border-bottom:1px solid var(--border-color); color:var(--text-primary); vertical-align:middle; }

        .tjp-shell .custom-table tr:hover td { background:var(--primary-tint); }

        .tjp-shell .user-cell { display:flex; flex-direction:column; gap:2px; }

        .tjp-shell .user-name { font-weight:700; color:var(--text-primary); }

        .tjp-shell .user-email { font-size:0.78rem; color:var(--text-muted); }


        /* Modals */
        .tjp-shell .modal { position:fixed; inset:0; background:rgba(15, 23, 42, 0.6); backdrop-filter:blur(6px); display:none; align-items:center; justify-content:center; z-index:200; padding:20px; }

        .tjp-shell .modal.active { display:flex; }

        .tjp-shell .modal-content { background:#FFFFFF; border:1px solid var(--border-color); border-radius:18px; width:100%; max-width:540px; max-height:90vh; overflow-y:auto; padding:28px; position:relative; box-shadow:0 25px 60px rgba(0,0,0,0.12); }

        .tjp-shell .modal-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; border-bottom:1px solid var(--border-color); padding-bottom:14px; }

        .tjp-shell .modal-header h3 { font-size:1.25rem; font-weight:700; color:var(--text-primary); }

        .tjp-shell .modal-close { background:transparent; border:none; color:var(--text-muted); font-size:1.2rem; cursor:pointer; }

        .tjp-shell .form-group { margin-bottom:16px; }

        .tjp-shell .form-label { display:block; font-size:0.825rem; font-weight:600; color:var(--text-secondary); margin-bottom:6px; }

        .tjp-shell .form-control { width:100%; background:#FFFFFF; border:1px solid var(--border-color); border-radius:10px; padding:10px 14px; color:var(--text-primary); font-size:0.875rem; outline:none; transition:border-color 0.2s; }

        .tjp-shell .form-control:focus { border-color:var(--primary); box-shadow:0 0 0 3px var(--primary-glow); }

        .tjp-shell .form-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }

        .tjp-shell .form-check { display:flex; align-items:center; gap:8px; cursor:pointer; }

        .tjp-shell .form-check input { width:18px; height:18px; cursor:pointer; }

        .tjp-shell .modal-footer { margin-top:24px; display:flex; justify-content:flex-end; gap:10px; border-top:1px solid var(--border-color); padding-top:16px; }

        .tjp-shell .btn-cancel { background:transparent; border:1px solid var(--border-color); color:var(--text-secondary); padding:9px 18px; border-radius:10px; cursor:pointer; font-weight:600; }

        .tjp-shell .btn-submit { background:linear-gradient(135deg, var(--primary-bright), var(--primary)); color:#fff; border:none; padding:9px 20px; border-radius:10px; font-weight:700; cursor:pointer; box-shadow:0 4px 12px rgba(9, 80, 159, 0.25); }


        .tjp-shell .alert-status { background:#F0FDF4; border:1px solid #BBF7D0; color:#166534; padding:12px 18px; border-radius:12px; margin-bottom:24px; display:flex; align-items:center; gap:10px; font-weight:600; }

        .tjp-shell .alert-error { background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:12px 18px; border-radius:12px; margin-bottom:24px; display:flex; align-items:center; gap:10px; font-weight:600; }

    

</style>
<div class="tjp-shell">
<main class="main-content">
        <!-- Top Header -->
        <header class="top-header">
            <div style="font-weight:700; color:var(--text-primary); font-size:1rem; display:flex; align-items:center; gap:8px;">
                <i class="fa-solid fa-shield-halved" style="color:var(--primary);"></i>
                <span>Portal Administrator Tirta Jatik Pers</span>
            </div>
            <div style="display:flex; align-items:center; gap:16px;">
                <a href="{{ route('tirta-jatik-pers.katalog') }}" target="_blank" style="color:var(--text-muted); text-decoration:none; font-size:0.875rem; display:flex; align-items:center; gap:6px;">
                    <i class="fa-solid fa-globe"></i>
                    <span>Lihat Katalog</span>
                </a>
            </div>
        </header>

        <div class="content-area">
            <!-- Alert Messages -->
            @if(session('status'))
                <div class="alert-status">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-title">
                    <h1>
                        <i class="fa-solid fa-crown" style="color:var(--accent-gold);"></i>
                        <span>Kelola Paket & Akses Langganan</span>
                    </h1>
                    <p>Atur paket harga berlangganan baca naskah dan kelola izin akses pembaca secara fleksibel.</p>
                </div>
                <div class="header-actions">
                    <form action="{{ route('tirta-jatik-pers.langganan.toggle-visibility') }}" method="POST" style="display:inline;">
                        @csrf
                        @if($showLangganan)
                            <button type="submit" class="btn-table-action" style="padding:10px 16px; border-color:#FECACA; background:#FEF2F2; color:#DC2626;" title="Sembunyikan menu & paket langganan dari Halaman Utama">
                                <i class="fa-solid fa-eye-slash"></i>
                                <span>Sembunyikan di Halaman Utama</span>
                            </button>
                        @else
                            <button type="submit" class="btn-table-action" style="padding:10px 16px; border-color:#BBF7D0; background:#F0FDF4; color:#16A34A;" title="Tampilkan kembali menu & paket langganan di Halaman Utama">
                                <i class="fa-solid fa-eye"></i>
                                <span>Tampilkan di Halaman Utama</span>
                            </button>
                        @endif
                    </form>
                    <button type="button" class="btn-add-secondary" onclick="openGrantModal()">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Beri Akses ke User</span>
                    </button>
                    <button type="button" class="btn-add" onclick="openAddPlanModal()">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Paket Baru</span>
                    </button>
                </div>
            </div>

            @if(!$showLangganan)
                <div style="background:#FFFBEB; border:1px solid #FDE68A; color:#92400E; padding:14px 18px; border-radius:12px; margin-bottom:24px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:10px; font-weight:600; font-size:0.875rem;">
                        <i class="fa-solid fa-eye-slash" style="color:#D97706;"></i>
                        <span>Fitur Langganan sedang <strong>disembunyikan</strong> dari Halaman Utama. Pengunjung tidak akan melihat tombol atau paket langganan di katalog.</span>
                    </div>
                    <form action="{{ route('tirta-jatik-pers.langganan.toggle-visibility') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-table-action" style="background:#FFFFFF; border-color:#F59E0B; color:#B45309;">
                            <i class="fa-solid fa-eye"></i> Tampilkan Sekarang
                        </button>
                    </form>
                </div>
            @endif

            <!-- Stats Overview -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(29, 112, 208, 0.18); color:#60A5FA;">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div class="stat-info">
                        <h4>Total Paket</h4>
                        <div class="stat-val">{{ $totalPaket }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(31, 155, 74, 0.18); color:#4ade80;">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h4>Anggota Aktif</h4>
                        <div class="stat-val">{{ $totalMemberAktif }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(251, 188, 0, 0.18); color:var(--accent-gold);">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <div class="stat-info">
                        <h4>Total Penerimaan</h4>
                        <div class="stat-val">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 1: PAKET LANGGANAN (HARGA DIATUR ADMIN) -->
            <div class="section-box">
                <div class="section-header">
                    <div>
                        <div class="section-title">
                            <i class="fa-solid fa-tags" style="color:#60A5FA;"></i>
                            <span>Daftar Paket Langganan Pembaca</span>
                        </div>
                        <div class="section-subtitle">Harga dan durasi paket yang tampil di halaman katalog untuk membuka naskah terkunci.</div>
                    </div>
                </div>

                <div class="plans-grid">
                    @forelse($pakets as $p)
                        <div class="plan-card">
                            <div>
                                <div class="plan-card-header">
                                    <div class="plan-name">{{ $p->nama }}</div>
                                    <span class="plan-duration-badge">
                                        <i class="fa-regular fa-clock"></i>
                                        <span>{{ $p->durasi_hari }} Hari</span>
                                    </span>
                                </div>
                                <div class="plan-price">
                                    {{ $p->formatted_harga }}
                                    <span>/ {{ $p->durasi_hari }} hari</span>
                                </div>
                                <div class="plan-desc">
                                    {{ $p->deskripsi ?: 'Akses penuh membaca naskah dan buku ber-ISBN.' }}
                                </div>
                                @if($p->fitur)
                                    <ul class="plan-features">
                                        @foreach(explode(',', $p->fitur) as $f)
                                            <li>
                                                <i class="fa-solid fa-check"></i>
                                                <span>{{ trim($f) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div class="plan-card-footer">
                                <span class="badge-status {{ $p->is_active ? 'active' : 'inactive' }}">
                                    <i class="fa-solid {{ $p->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                    <span>{{ $p->is_active ? 'Tampil' : 'Disembunyikan' }}</span>
                                </span>

                                <div class="plan-btn-group">
                                    <form action="{{ route('tirta-jatik-pers.langganan.paket.toggle', $p->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-table-action" title="{{ $p->is_active ? 'Sembunyikan paket ini' : 'Tampilkan paket ini' }}">
                                            <i class="fa-solid {{ $p->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                            <span>{{ $p->is_active ? 'Hide' : 'Tampil' }}</span>
                                        </button>
                                    </form>
                                    <button type="button" class="btn-table-action" onclick="openEditPlanModal({{ json_encode($p) }})">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </button>
                                    <form action="{{ route('tirta-jatik-pers.langganan.paket.delete', $p->id) }}" method="POST" onsubmit="return confirm('Hapus paket langganan ini?');" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-table-action btn-table-delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="grid-column: 1 / -1; text-align:center; padding:40px; color:var(--text-muted);">
                            <i class="fa-solid fa-box-open" style="font-size:2.5rem; margin-bottom:12px; display:block;"></i>
                            Belum ada paket langganan yang dibuat. Klik tombol <strong>Tambah Paket Baru</strong> di atas untuk membuat.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- SECTION 2: DAFTAR PENGGUNA BERLANGGANAN -->
            <div class="section-box">
                <div class="section-header">
                    <div>
                        <div class="section-title">
                            <i class="fa-solid fa-user-check" style="color:var(--accent-green);"></i>
                            <span>Daftar Anggota Berlangganan (User Subscriptions)</span>
                        </div>
                        <div class="section-subtitle">Pengguna yang memiliki hak akses membaca naskah ber-ISBN.</div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Paket</th>
                                <th>Biaya</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Berlaku Hingga</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($userLangganans as $ul)
                                @php
                                    $isExpired = $ul->berakhir_pada ? \Carbon\Carbon::parse($ul->berakhir_pada)->isPast() : true;
                                    $isCurrentActive = ($ul->status === 'aktif' && !$isExpired);
                                @endphp
                                <tr>
                                    <td>
                                        <div class="user-cell">
                                            <span class="user-name">{{ $ul->user_name }}</span>
                                            <span class="user-email">{{ $ul->user_email }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <strong style="color:#fff;">{{ $ul->nama_paket }}</strong>
                                    </td>
                                    <td>
                                        <span style="color:var(--accent-gold); font-weight:700;">Rp {{ number_format($ul->harga, 0, ',', '.') }}</span>
                                    </td>
                                    <td>
                                        <div style="display:flex; flex-direction:column; gap:4px;">
                                            <span style="color:var(--text-secondary); font-size:0.82rem;">{{ $ul->metode_pembayaran }}</span>
                                            @if($ul->bukti_pembayaran)
                                                <a href="{{ \Illuminate\Support\Facades\Storage::url($ul->bukti_pembayaran) }}" target="_blank" class="btn-table-action" style="display:inline-flex; align-items:center; gap:5px; padding:3px 8px; font-size:0.75rem; color:var(--primary-bright); border-color:var(--primary-dim); width:fit-content; text-decoration:none;" title="Lihat Bukti Transfer">
                                                    <i class="fa-solid fa-receipt"></i> Bukti Transfer
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($isCurrentActive)
                                            <span class="badge-status active">
                                                <i class="fa-solid fa-circle-check"></i>
                                                <span>Aktif</span>
                                            </span>
                                        @elseif($ul->status === 'menunggu_verifikasi')
                                            <span class="badge-status" style="background:rgba(59, 130, 246, 0.15); color:#60A5FA; border:1px solid rgba(59, 130, 246, 0.35);">
                                                <i class="fa-solid fa-clock"></i>
                                                <span>Verifikasi</span>
                                            </span>
                                        @elseif($ul->status === 'menunggu_pembayaran')
                                            <span class="badge-status" style="background:rgba(251, 188, 0, 0.15); color:var(--accent-gold); border:1px solid rgba(251, 188, 0, 0.35);">
                                                <i class="fa-solid fa-hourglass-start"></i>
                                                <span>Menunggu Bayar</span>
                                            </span>
                                        @elseif($ul->status === 'ditolak')
                                            <span class="badge-status" style="background:rgba(239, 68, 68, 0.15); color:#f87171; border:1px solid rgba(239, 68, 68, 0.35);">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                <span>Ditolak</span>
                                            </span>
                                        @else
                                            <span class="badge-status inactive">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                <span>Kadaluarsa</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span style="color:{{ $isCurrentActive ? '#fff' : 'var(--text-muted)' }};">
                                            {{ $ul->berakhir_pada ? \Carbon\Carbon::parse($ul->berakhir_pada)->format('d M Y') : '-' }}
                                        </span>
                                    </td>
                                    <td style="text-align:right;">
                                        @if(!$isCurrentActive)
                                            <form action="{{ route('tirta-jatik-pers.langganan.user.update-status', $ul->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="action" value="aktifkan">
                                                <button type="submit" class="btn-table-action" style="color:#86efac; border-color:rgba(31,155,74,0.4);" title="Verifikasi & Aktifkan Langganan">
                                                    <i class="fa-solid fa-check"></i> Aktifkan
                                                </button>
                                            </form>
                                            @if($ul->status === 'menunggu_verifikasi' || $ul->status === 'menunggu_pembayaran')
                                                <form action="{{ route('tirta-jatik-pers.langganan.user.update-status', $ul->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Tolak pembayaran langganan ini?');">
                                                    @csrf
                                                    <input type="hidden" name="action" value="tolak">
                                                    <button type="submit" class="btn-table-action btn-table-delete" title="Tolak">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <form action="{{ route('tirta-jatik-pers.langganan.user.update-status', $ul->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="action" value="perpanjang">
                                                <input type="hidden" name="tambah_hari" value="30">
                                                <button type="submit" class="btn-table-action" title="Perpanjang 30 Hari">
                                                    <i class="fa-solid fa-calendar-plus"></i> +30 Hari
                                                </button>
                                            </form>
                                            <form action="{{ route('tirta-jatik-pers.langganan.user.update-status', $ul->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Nonaktifkan akses langganan untuk user ini?');">
                                                @csrf
                                                <input type="hidden" name="action" value="nonaktifkan">
                                                <button type="submit" class="btn-table-action btn-table-delete" title="Nonaktifkan">
                                                    <i class="fa-solid fa-ban"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align:center; padding:32px; color:var(--text-muted);">
                                        Belum ada pengguna yang berlangganan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="margin-top:20px;">
                    {{ $userLangganans->links() }}
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Tambah Paket -->
    <div class="modal" id="modalAddPlan">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Tambah Paket Langganan Baru</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalAddPlan')">&times;</button>
            </div>
            <form action="{{ route('tirta-jatik-pers.langganan.paket.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Paket *</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Paket 1 Bulan" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Harga (Rupiah) *</label>
                        <input type="number" name="harga" class="form-control" placeholder="Contoh: 49000" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Durasi Masa Aktif (Hari) *</label>
                        <input type="number" name="durasi_hari" class="form-control" value="30" min="1" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="2" placeholder="Jelaskan ringkas manfaat paket ini..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Fitur / Keunggulan (Pisahkan dengan koma)</label>
                    <input type="text" name="fitur" class="form-control" placeholder="Baca seluruh naskah, Mode layar penuh, Bebas iklan">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" name="urutan" class="form-control" value="0">
                    </div>
                    <div class="form-group" style="display:flex; align-items:flex-end; padding-bottom:10px;">
                        <label class="form-check">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span style="color:#fff; font-weight:600;">Aktifkan Paket Ini</span>
                        </label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('modalAddPlan')">Batal</button>
                    <button type="submit" class="btn-submit">Simpan Paket</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Paket -->
    <div class="modal" id="modalEditPlan">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Paket Langganan</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEditPlan')">&times;</button>
            </div>
            <form id="formEditPlan" action="" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Paket *</label>
                    <input type="text" id="edit_nama" name="nama" class="form-control" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Harga (Rupiah) *</label>
                        <input type="number" id="edit_harga" name="harga" class="form-control" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Durasi Masa Aktif (Hari) *</label>
                        <input type="number" id="edit_durasi" name="durasi_hari" class="form-control" min="1" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea id="edit_deskripsi" name="deskripsi" class="form-control" rows="2"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Fitur / Keunggulan (Pisahkan dengan koma)</label>
                    <input type="text" id="edit_fitur" name="fitur" class="form-control">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" id="edit_urutan" name="urutan" class="form-control">
                    </div>
                    <div class="form-group" style="display:flex; align-items:flex-end; padding-bottom:10px;">
                        <label class="form-check">
                            <input type="checkbox" id="edit_is_active" name="is_active" value="1">
                            <span style="color:#fff; font-weight:600;">Aktifkan Paket Ini</span>
                        </label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('modalEditPlan')">Batal</button>
                    <button type="submit" class="btn-submit">Perbarui Paket</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Beri Akses Langganan ke User -->
    <div class="modal" id="modalGrantUser">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Beri Akses Langganan ke Pengguna</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalGrantUser')">&times;</button>
            </div>
            <form action="{{ route('tirta-jatik-pers.langganan.user.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Pilih Pengguna *</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">-- Pilih Akun Pengguna --</option>
                        @foreach($allUsers as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }}) - Role: {{ $u->role }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Pilih Paket Langganan *</label>
                    <select name="paket_id" class="form-control" required>
                        <option value="">-- Pilih Paket --</option>
                        @foreach($pakets as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }} - {{ $p->formatted_harga }} ({{ $p->durasi_hari }} Hari)</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan / Alasan Pemberian Akses</label>
                    <input type="text" name="catatan_admin" class="form-control" placeholder="Contoh: Pembayaran transfer langsung atau apresiasi penulis">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('modalGrantUser')">Batal</button>
                    <button type="submit" class="btn-submit">Berikan Akses Sekarang</button>
                </div>
            </form>
        </div>
    </div>

    
</div>
<script>
        function openAddPlanModal() {
            document.getElementById('modalAddPlan').classList.add('active');
        }
        function openGrantModal() {
            document.getElementById('modalGrantUser').classList.add('active');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        function openEditPlanModal(plan) {
            document.getElementById('formEditPlan').action = '/tirta-jatik-pers/langganan/paket/' + plan.id + '/update';
            document.getElementById('edit_nama').value = plan.nama;
            document.getElementById('edit_harga').value = plan.harga;
            document.getElementById('edit_durasi').value = plan.durasi_hari;
            document.getElementById('edit_deskripsi').value = plan.deskripsi || '';
            document.getElementById('edit_fitur').value = plan.fitur || '';
            document.getElementById('edit_urutan').value = plan.urutan || 0;
            document.getElementById('edit_is_active').checked = !!plan.is_active;

            document.getElementById('modalEditPlan').classList.add('active');
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
            }
        }
    </script>

@endsection
