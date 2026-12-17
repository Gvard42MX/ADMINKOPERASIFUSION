@extends('layouts.app')

@section('section_name', 'Tirta Jatik Pers — Kelola Banner')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>

.tjp-shell { font-family: 'Inter', sans-serif; color: var(--text-primary, #0F172A); }


        .tjp-shell {
            /* Palette Resmi Tirta Jatik Pers */
            --primary: #09509F;           /* Royal Blue */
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

        .tjp-shell .content-area { padding:32px; max-width:1200px; width:100%; margin:0 auto; }


        /* Header Row */
        .tjp-shell .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; flex-wrap:wrap; gap:16px; }

        .tjp-shell .page-title h1 { font-size:1.6rem; font-weight:700; color:var(--text-primary); }

        .tjp-shell .page-title p { font-size:0.875rem; color:var(--text-muted); margin-top:4px; }

        .tjp-shell .btn-add { background:linear-gradient(135deg, var(--primary-bright), var(--primary)); color:#fff; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:600; display:inline-flex; align-items:center; gap:8px; border:none; cursor:pointer; box-shadow:0 4px 12px rgba(9, 80, 159, 0.25); transition:all 0.2s; }

        .tjp-shell .btn-add:hover { transform:translateY(-1px); }


        /* Banner Cards Grid */
        .tjp-shell .banners-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(360px, 1fr)); gap:24px; margin-bottom:40px; }

        .tjp-shell .banner-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; overflow:hidden; display:flex; flex-direction:column; box-shadow:0 4px 20px rgba(0,0,0,0.04); transition:transform 0.2s; }

        .tjp-shell .banner-card:hover { transform:translateY(-3px); box-shadow:0 12px 30px rgba(9, 80, 159, 0.1); }

        .tjp-shell .banner-preview-box { width:100%; height:180px; position:relative; background:#F1F5F9; overflow:hidden; }

        .tjp-shell .banner-preview-box img { width:100%; height:100%; object-fit:cover; }

        .tjp-shell .banner-badge-status { position:absolute; top:12px; left:12px; padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:700; }

        .tjp-shell .badge-active { background:rgba(31, 155, 74, 0.9); color:#fff; }

        .tjp-shell .badge-inactive { background:rgba(231, 51, 42, 0.9); color:#fff; }

        .tjp-shell .banner-order-tag { position:absolute; top:12px; right:12px; background:rgba(15, 23, 42, 0.75); color:#fff; padding:4px 10px; border-radius:8px; font-size:0.75rem; font-weight:600; }


        .tjp-shell .banner-body { padding:18px; display:flex; flex-direction:column; gap:8px; flex:1; }

        .tjp-shell .banner-title { font-size:1.05rem; font-weight:700; color:var(--text-primary); line-height:1.35; }

        .tjp-shell .banner-sub { font-size:0.825rem; color:var(--text-secondary); line-height:1.5; }

        .tjp-shell .banner-link { font-size:0.78rem; color:var(--primary); display:flex; align-items:center; gap:6px; margin-top:4px; word-break:break-all; }


        .tjp-shell .banner-actions { padding:14px 18px; border-top:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center; background:var(--bg-elevated); }

        .tjp-shell .btn-edit { background:#FFFFFF; color:var(--text-primary); border:1px solid var(--border-color); padding:6px 12px; border-radius:8px; font-size:0.8rem; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:6px; }

        .tjp-shell .btn-edit:hover { background:var(--primary-tint); color:var(--primary); border-color:var(--primary); }

        .tjp-shell .btn-delete { background:rgba(239, 68, 68, 0.1); color:#ef4444; border:1px solid rgba(239, 68, 68, 0.25); padding:6px 12px; border-radius:8px; font-size:0.8rem; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:6px; }

        .tjp-shell .btn-delete:hover { background:rgba(239, 68, 68, 0.2); }


        /* Modal */
        .tjp-shell .modal { position:fixed; inset:0; background:rgba(15, 23, 42, 0.6); backdrop-filter:blur(6px); display:none; align-items:center; justify-content:center; z-index:200; padding:20px; }

        .tjp-shell .modal.active { display:flex; }

        .tjp-shell .modal-content { background:#FFFFFF; border:1px solid var(--border-color); border-radius:18px; width:100%; max-width:580px; max-height:90vh; overflow-y:auto; padding:28px; position:relative; box-shadow:0 20px 50px rgba(0,0,0,0.12); }

        .tjp-shell .modal-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }

        .tjp-shell .modal-header h3 { font-size:1.25rem; font-weight:700; color:var(--text-primary); }

        .tjp-shell .modal-close { background:transparent; border:none; color:var(--text-muted); font-size:1.2rem; cursor:pointer; }

        .tjp-shell .form-group { margin-bottom:16px; }

        .tjp-shell .form-label { display:block; font-size:0.825rem; font-weight:600; color:var(--text-secondary); margin-bottom:6px; }

        .tjp-shell .form-control { width:100%; background:#FFFFFF; border:1px solid var(--border-color); border-radius:10px; padding:10px 14px; color:var(--text-primary); font-size:0.875rem; outline:none; }

        .tjp-shell .form-control:focus { border-color:var(--primary); box-shadow:0 0 0 3px var(--primary-glow); }

        .tjp-shell .form-check { display:flex; align-items:center; gap:8px; }

        .tjp-shell .form-check input { width:18px; height:18px; cursor:pointer; }

        .tjp-shell .modal-footer { margin-top:24px; display:flex; justify-content:flex-end; gap:10px; }

        .tjp-shell .btn-cancel { background:transparent; border:1px solid var(--border-color); color:var(--text-secondary); padding:9px 18px; border-radius:10px; cursor:pointer; font-weight:600; }

        .tjp-shell .btn-submit { background:linear-gradient(135deg, var(--primary-bright), var(--primary)); color:#fff; border:none; padding:9px 20px; border-radius:10px; font-weight:700; cursor:pointer; box-shadow:0 4px 12px rgba(9, 80, 159, 0.25); }

        
        .tjp-shell .alert-status { background:#F0FDF4; border:1px solid #BBF7D0; color:#166534; padding:12px 18px; border-radius:12px; margin-bottom:24px; display:flex; align-items:center; gap:10px; }

    

</style>
<div class="tjp-shell">
<main class="main-content">
        <header class="top-header">
            <div>
                <a href="{{ route('tirta-jatik-pers.katalog') }}" target="_blank" style="color:var(--primary); text-decoration:none; font-size:0.875rem; font-weight:600; display:flex; align-items:center; gap:6px;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>Lihat Katalog Publik</span>
                </a>
            </div>
            <div style="color:var(--text-secondary); font-weight:600;">
                <i class="fa-solid fa-user-shield" style="color:var(--accent-gold);"></i>
                <span>{{ (auth()->user()->name ?? 'Admin') }}</span>
            </div>
        </header>

        <div class="content-area">
            @if(session('status'))
                <div class="alert-status">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <div class="page-header">
                <div class="page-title">
                    <h1>Kelola Banner Slider Header</h1>
                    <p>Atur gambar, judul, dan urutan banner yang berputar otomatis di halaman utama katalog.</p>
                </div>
                <button type="button" class="btn-add" onclick="openCreateModal()">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Banner Baru</span>
                </button>
            </div>

            <!-- Banners List -->
            @if($banners->count() > 0)
                <div class="banners-grid">
                    @foreach($banners as $b)
                        <div class="banner-card">
                            <div class="banner-preview-box">
                                <img src="{{ asset($b->gambar) }}" alt="{{ $b->judul }}">
                                <span class="banner-badge-status {{ $b->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $b->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <span class="banner-order-tag">
                                    Urutan: #{{ $b->urutan }}
                                </span>
                            </div>
                            <div class="banner-body">
                                <div class="banner-title">{{ $b->judul ?: '(Tanpa Judul)' }}</div>
                                @if($b->sub_judul)
                                    <div class="banner-sub">{{ $b->sub_judul }}</div>
                                @endif
                                @if($b->link_url)
                                    <div class="banner-link">
                                        <i class="fa-solid fa-link"></i>
                                        <span>{{ $b->link_url }} ({{ $b->tombol_teks ?: 'Lihat' }})</span>
                                    </div>
                                @endif
                            </div>
                            <div class="banner-actions">
                                <button type="button" class="btn-edit" onclick="openEditModal({{ json_encode($b) }})">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('tirta-jatik-pers.banner.delete', $b->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus banner ini?');">
                                    @csrf
                                    <button type="submit" class="btn-delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; padding:48px 24px; text-align:center;">
                    <i class="fa-solid fa-images" style="font-size:3rem; color:var(--text-muted); margin-bottom:14px;"></i>
                    <h3 style="color:#fff; margin-bottom:8px;">Belum Ada Banner</h3>
                    <p style="color:var(--text-muted); margin-bottom:20px;">Silakan tambahkan banner slide untuk ditampilkan di halaman depan katalog.</p>
                    <button type="button" class="btn-add" onclick="openCreateModal()">
                        <i class="fa-solid fa-plus"></i> Tambah Banner
                    </button>
                </div>
            @endif
        </div>
    </main>

    <!-- Modal Tambah Banner -->
    <div class="modal" id="createModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Tambah Banner Baru</h3>
                <button type="button" class="modal-close" onclick="closeModal('createModal')">&times;</button>
            </div>
            <form action="{{ route('tirta-jatik-pers.banner.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Upload Gambar Banner * (Rekomendasi 1200 x 420 px)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Judul Banner (Opsional)</label>
                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Penerbitan Buku Ber-ISBN Resmi">
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi / Sub-judul (Opsional)</label>
                    <textarea name="sub_judul" class="form-control" rows="2" placeholder="Deskripsi singkat yang tampil di atas banner"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Tautan / Link URL (Opsional)</label>
                    <input type="text" name="link_url" class="form-control" placeholder="Contoh: #daftar-katalog atau https://...">
                </div>
                <div class="form-group">
                    <label class="form-label">Teks Tombol (Default: Jelajahi Buku)</label>
                    <input type="text" name="tombol_teks" class="form-control" placeholder="Jelajahi Buku">
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan Tampil (0, 1, 2, ...)</label>
                    <input type="number" name="urutan" class="form-control" value="0">
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" name="is_active" id="createActive" value="1" checked>
                    <label for="createActive" style="color:#fff; font-weight:600; cursor:pointer;">Aktifkan banner sekarang</label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('createModal')">Batal</button>
                    <button type="submit" class="btn-submit">Simpan Banner</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Banner -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Banner</h3>
                <button type="button" class="modal-close" onclick="closeModal('editModal')">&times;</button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Ganti Gambar (Biarkan kosong jika tidak diubah)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <div id="editCurrentThumb" style="margin-top:8px;"></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Judul Banner</label>
                    <input type="text" name="judul" id="editJudul" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi / Sub-judul</label>
                    <textarea name="sub_judul" id="editSubJudul" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Tautan / Link URL</label>
                    <input type="text" name="link_url" id="editLinkUrl" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Teks Tombol</label>
                    <input type="text" name="tombol_teks" id="editTombolTeks" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="urutan" id="editUrutan" class="form-control">
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" name="is_active" id="editActive" value="1">
                    <label for="editActive" style="color:#fff; font-weight:600; cursor:pointer;">Aktifkan banner</label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('editModal')">Batal</button>
                    <button type="submit" class="btn-submit">Perbarui Banner</button>
                </div>
            </form>
        </div>
    </div>

    
</div>
<script>
        function openCreateModal() {
            document.getElementById('createModal').classList.add('active');
        }
        function openEditModal(banner) {
            document.getElementById('editForm').action = '/tirta-jatik-pers/banner/' + banner.id + '/update';
            document.getElementById('editJudul').value = banner.judul || '';
            document.getElementById('editSubJudul').value = banner.sub_judul || '';
            document.getElementById('editLinkUrl').value = banner.link_url || '';
            document.getElementById('editTombolTeks').value = banner.tombol_teks || 'Jelajahi Buku';
            document.getElementById('editUrutan').value = banner.urutan || 0;
            document.getElementById('editActive').checked = Boolean(banner.is_active);

            document.getElementById('editCurrentThumb').innerHTML = `
                <div style="font-size:0.75rem; color:var(--text-muted); margin-bottom:4px;">Gambar saat ini:</div>
                <img src="/${banner.gambar}" style="height:60px; border-radius:6px; object-fit:cover;">
            `;

            document.getElementById('editModal').classList.add('active');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }
    </script>

@endsection
