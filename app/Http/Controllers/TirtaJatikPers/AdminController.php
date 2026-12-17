<?php

namespace App\Http\Controllers\TirtaJatikPers;

use App\Http\Controllers\Controller;
use App\Models\TirtaJatikPers\Banner;
use App\Models\TirtaJatikPers\Naskah;
use App\Models\TirtaJatikPers\PaketLangganan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalNaskah = Naskah::count();
        $totalPengguna = DB::table('akun_pengguna')->count();
        $naskahDisetujui = Naskah::where('status', 'Disetujui')->count();
        $dalamPeninjauan = Naskah::where('status', 'Dalam Peninjauan')->count();

        $naskahTerbaru = Naskah::with('penuliss')->latest()->take(5)->get();
        $usersTerbaru = DB::table('akun_pengguna')->latest()->take(4)->get();

        return view('tirta-jatik-pers.admin.dashboard', compact(
            'totalNaskah',
            'totalPengguna',
            'naskahDisetujui',
            'dalamPeninjauan',
            'naskahTerbaru',
            'usersTerbaru'
        ));
    }

    public function reviewNaskah(Request $request)
    {
        $status = $request->query('status', 'all');
        $query = Naskah::with('penuliss');

        if ($status !== 'all') {
            if ($status === 'peninjauan') {
                $query->where('status', 'Dalam Peninjauan');
            } elseif ($status === 'disetujui') {
                $query->where('status', 'Disetujui');
            } elseif ($status === 'revisi') {
                $query->where('status', 'Revisi');
            } elseif ($status === 'ditolak') {
                $query->where('status', 'Ditolak');
            }
        }

        $naskahs = $query->latest()->paginate(10)->withQueryString();

        return view('tirta-jatik-pers.admin.review-naskah', compact('naskahs', 'status'));
    }

    public function detailReviewNaskah($id)
    {
        $naskah = Naskah::with('penuliss')->findOrFail($id);

        return view('tirta-jatik-pers.admin.detail-review-naskah', compact('naskah'));
    }

    public function updateStatus(Request $request, $id)
    {
        $naskah = Naskah::findOrFail($id);
        $action = $request->input('action');

        if ($action === 'setujui') {
            $naskah->status = 'Disetujui';
            if (!$naskah->isbn) {
                $naskah->isbn = '978-623-' . rand(1000, 9999) . '-' . rand(100, 999) . '-' . rand(0, 9);
            }
            $naskah->catatan_revisi = null;
        } elseif ($action === 'revisi') {
            $naskah->status = 'Revisi';
            $naskah->catatan_revisi = $request->input('catatan_revisi');
        } elseif ($action === 'tolak') {
            $naskah->status = 'Ditolak';
            $naskah->catatan_revisi = null;
        }

        $naskah->save();

        return redirect()->route('tirta-jatik-pers.review-naskah')->with('status', 'Status naskah berhasil diperbarui!');
    }

    public function bukuTerbit(Request $request)
    {
        $sort = $request->query('sort', 'newest');
        $search = $request->query('search');
        $query = Naskah::with('penuliss')->whereIn('status', ['Disetujui', 'Diterbitkan']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('sub_judul', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('penuliss', function ($pq) use ($search) {
                        $pq->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($sort === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $naskahs = $query->paginate(10)->withQueryString();

        return view('tirta-jatik-pers.admin.buku-terbit', compact('naskahs', 'sort', 'search'));
    }

    public function storeBukuTerbit(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'sub_judul' => 'nullable|string|max:255',
            'penulis_nama' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:100',
            'sinopsis' => 'nullable|string',
            'foto_sampul' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'file_naskah' => 'nullable|mimes:pdf|max:20480',
        ]);

        $naskah = new Naskah();
        $naskah->judul = $request->input('judul');
        $naskah->sub_judul = $request->input('sub_judul');
        $naskah->sinopsis = $request->input('sinopsis') ?? '';
        $naskah->status = 'Disetujui';
        $naskah->isbn = $request->input('isbn') ?: ('978-623-' . rand(1000, 9999) . '-' . rand(100, 999) . '-' . rand(0, 9));

        if ($request->hasFile('foto_sampul')) {
            $naskah->foto_sampul = $request->file('foto_sampul')->store('covers', 'public');
        }
        if ($request->hasFile('file_naskah')) {
            $naskah->file_naskah = $request->file('file_naskah')->store('naskahs', 'public');
        }

        $naskah->save();
        $this->syncBukuAuthors($naskah, $request->input('penulis_nama'));

        return redirect()->route('tirta-jatik-pers.buku-terbit')->with('status', 'Buku terbit berhasil ditambahkan!');
    }

    public function updateBukuTerbit(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'sub_judul' => 'nullable|string|max:255',
            'penulis_nama' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:100',
            'sinopsis' => 'nullable|string',
            'foto_sampul' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'file_naskah' => 'nullable|mimes:pdf|max:20480',
        ]);

        $naskah = Naskah::findOrFail($id);
        $naskah->judul = $request->input('judul');
        $naskah->sub_judul = $request->input('sub_judul');
        $naskah->sinopsis = $request->input('sinopsis') ?? '';
        $naskah->isbn = $request->input('isbn') ?: $naskah->isbn;

        if ($request->hasFile('foto_sampul')) {
            if ($naskah->foto_sampul && Storage::disk('public')->exists($naskah->foto_sampul)) {
                Storage::disk('public')->delete($naskah->foto_sampul);
            }
            $naskah->foto_sampul = $request->file('foto_sampul')->store('covers', 'public');
        }
        if ($request->hasFile('file_naskah')) {
            if ($naskah->file_naskah && Storage::disk('public')->exists($naskah->file_naskah)) {
                Storage::disk('public')->delete($naskah->file_naskah);
            }
            $naskah->file_naskah = $request->file('file_naskah')->store('naskahs', 'public');
        }

        $naskah->save();
        $this->syncBukuAuthors($naskah, $request->input('penulis_nama'));

        return redirect()->route('tirta-jatik-pers.buku-terbit')->with('status', 'Data buku terbit berhasil diperbarui!');
    }

    public function deleteBukuTerbit($id)
    {
        $naskah = Naskah::findOrFail($id);

        if ($naskah->foto_sampul && Storage::disk('public')->exists($naskah->foto_sampul)) {
            Storage::disk('public')->delete($naskah->foto_sampul);
        }
        if ($naskah->file_naskah && Storage::disk('public')->exists($naskah->file_naskah)) {
            Storage::disk('public')->delete($naskah->file_naskah);
        }

        $naskah->penuliss()->delete();
        $naskah->delete();

        return redirect()->route('tirta-jatik-pers.buku-terbit')->with('status', 'Buku terbit berhasil dihapus!');
    }

    private function syncBukuAuthors(Naskah $naskah, string $penulisNama): void
    {
        $names = array_values(array_filter(array_map('trim', explode(',', $penulisNama))));
        if (empty($names)) {
            return;
        }

        $naskah->penuliss()->delete();
        foreach ($names as $index => $nama) {
            $naskah->penuliss()->create([
                'nama' => $nama,
                'urutan' => $index + 1,
                'email' => '',
                'biodata' => '',
            ]);
        }
    }

    public function pengguna(Request $request)
    {
        $search = $request->query('search');
        $query = DB::table('akun_pengguna');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $totalPengguna = DB::table('akun_pengguna')->count();

        return view('tirta-jatik-pers.admin.pengguna', compact('users', 'totalPengguna', 'search'));
    }

    public function banner(Request $request)
    {
        $banners = Banner::orderBy('urutan', 'asc')->get();

        return view('tirta-jatik-pers.admin.banner', compact('banners'));
    }

    public function storeBanner(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'judul' => 'nullable|string|max:255',
            'sub_judul' => 'nullable|string|max:500',
            'link_url' => 'nullable|string|max:255',
            'tombol_teks' => 'nullable|string|max:50',
            'urutan' => 'nullable|integer',
        ]);

        $path = $request->file('gambar')->store('banners', 'public');

        Banner::create([
            'judul' => $request->judul,
            'sub_judul' => $request->sub_judul,
            'gambar' => 'storage/' . $path,
            'link_url' => $request->link_url,
            'tombol_teks' => $request->tombol_teks ?: 'Jelajahi Buku',
            'urutan' => $request->urutan ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->back()->with('status', 'Banner baru berhasil ditambahkan!');
    }

    public function updateBanner(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $request->validate([
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'judul' => 'nullable|string|max:255',
            'sub_judul' => 'nullable|string|max:500',
            'link_url' => 'nullable|string|max:255',
            'tombol_teks' => 'nullable|string|max:50',
            'urutan' => 'nullable|integer',
        ]);

        $data = [
            'judul' => $request->judul,
            'sub_judul' => $request->sub_judul,
            'link_url' => $request->link_url,
            'tombol_teks' => $request->tombol_teks ?: 'Jelajahi Buku',
            'urutan' => $request->urutan ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('banners', 'public');
            $data['gambar'] = 'storage/' . $path;
        }

        $banner->update($data);

        return redirect()->back()->with('status', 'Banner berhasil diperbarui!');
    }

    public function deleteBanner($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();

        return redirect()->back()->with('status', 'Banner berhasil dihapus!');
    }

    public function langganan(Request $request)
    {
        $pakets = PaketLangganan::orderBy('urutan', 'asc')->get();

        $queryUserLangganan = DB::table('langganan_user')
            ->join('akun_pengguna', 'langganan_user.user_id', '=', 'akun_pengguna.id')
            ->select('langganan_user.*', 'akun_pengguna.name as user_name', 'akun_pengguna.email as user_email');

        $statusFilter = $request->query('status');
        if ($statusFilter) {
            $queryUserLangganan->where('langganan_user.status', $statusFilter);
        }

        $userLangganans = $queryUserLangganan->latest('langganan_user.created_at')->paginate(10)->withQueryString();

        $allUsers = DB::table('akun_pengguna')->orderBy('name', 'asc')->get();

        $totalPaket = PaketLangganan::count();
        $totalMemberAktif = DB::table('langganan_user')->where('status', 'aktif')->where('berakhir_pada', '>=', now())->count();
        $totalPendapatan = DB::table('langganan_user')->where('status', 'aktif')->sum('harga');
        $showLangganan = DB::table('settings')->where('key', 'show_langganan_katalog')->value('value') !== '0';

        return view('tirta-jatik-pers.admin.langganan', compact(
            'pakets',
            'userLangganans',
            'allUsers',
            'totalPaket',
            'totalMemberAktif',
            'totalPendapatan',
            'statusFilter',
            'showLangganan'
        ));
    }

    public function toggleLanggananVisibility()
    {
        $current = DB::table('settings')->where('key', 'show_langganan_katalog')->value('value');
        $next = ($current === '0') ? '1' : '0';

        DB::table('settings')->updateOrInsert(
            ['key' => 'show_langganan_katalog'],
            ['value' => $next, 'updated_at' => now(), 'created_at' => now()]
        );

        $msg = $next === '1'
            ? 'Fitur langganan sekarang ditampilkan di Halaman Utama!'
            : 'Fitur langganan berhasil disembunyikan dari Halaman Utama!';

        return redirect()->back()->with('status', $msg);
    }

    public function togglePaket($id)
    {
        $paket = PaketLangganan::findOrFail($id);
        $paket->is_active = !$paket->is_active;
        $paket->save();

        $msg = $paket->is_active
            ? "Paket \"{$paket->nama}\" sekarang ditampilkan."
            : "Paket \"{$paket->nama}\" berhasil disembunyikan.";

        return redirect()->back()->with('status', $msg);
    }

    public function storePaket(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'durasi_hari' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'fitur' => 'nullable|string',
            'urutan' => 'nullable|integer',
        ]);

        PaketLangganan::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'durasi_hari' => $request->durasi_hari,
            'deskripsi' => $request->deskripsi,
            'fitur' => $request->fitur,
            'is_active' => $request->has('is_active'),
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()->back()->with('status', 'Paket langganan baru berhasil ditambahkan!');
    }

    public function updatePaket(Request $request, $id)
    {
        $paket = PaketLangganan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'durasi_hari' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'fitur' => 'nullable|string',
            'urutan' => 'nullable|integer',
        ]);

        $paket->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'durasi_hari' => $request->durasi_hari,
            'deskripsi' => $request->deskripsi,
            'fitur' => $request->fitur,
            'is_active' => $request->has('is_active'),
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()->back()->with('status', 'Paket langganan berhasil diperbarui!');
    }

    public function deletePaket($id)
    {
        $paket = PaketLangganan::findOrFail($id);
        $paket->delete();

        return redirect()->back()->with('status', 'Paket langganan berhasil dihapus!');
    }

    public function updateStatusLangganan(Request $request, $id)
    {
        $action = $request->input('action');
        $langganan = DB::table('langganan_user')->where('id', $id)->first();
        if (!$langganan) {
            return redirect()->back()->with('error', 'Data langganan tidak ditemukan.');
        }

        if ($action === 'aktifkan') {
            $mulai = now();
            $durasi = (int) $request->input('durasi_hari', 0);
            if ($durasi <= 0 && $langganan->paket_id) {
                $pkt = DB::table('paket_langganan')->where('id', $langganan->paket_id)->first();
                if ($pkt && $pkt->durasi_hari) {
                    $durasi = (int) $pkt->durasi_hari;
                }
            }
            if ($durasi <= 0) {
                $durasi = 30;
            }

            DB::table('langganan_user')->where('id', $id)->update([
                'status' => 'aktif',
                'mulai_pada' => $mulai,
                'berakhir_pada' => $mulai->copy()->addDays($durasi),
                'updated_at' => now(),
            ]);
        } elseif ($action === 'tolak') {
            DB::table('langganan_user')->where('id', $id)->update([
                'status' => 'ditolak',
                'updated_at' => now(),
            ]);
        } elseif ($action === 'nonaktifkan') {
            DB::table('langganan_user')->where('id', $id)->update([
                'status' => 'kadaluarsa',
                'updated_at' => now(),
            ]);
        } elseif ($action === 'perpanjang') {
            $tambahHari = (int) $request->input('tambah_hari', 30);
            $currentEnd = Carbon::parse($langganan->berakhir_pada ?? now());
            $newEnd = $currentEnd->isFuture() ? $currentEnd->addDays($tambahHari) : now()->addDays($tambahHari);

            DB::table('langganan_user')->where('id', $id)->update([
                'status' => 'aktif',
                'berakhir_pada' => $newEnd,
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('status', 'Status langganan pengguna berhasil diperbarui!');
    }

    public function tambahLanggananUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:akun_pengguna,id',
            'paket_id' => 'required|exists:paket_langganan,id',
        ]);

        $paket = PaketLangganan::findOrFail($request->paket_id);
        $mulai = now();
        $berakhir = $mulai->copy()->addDays($paket->durasi_hari);

        DB::table('langganan_user')->insert([
            'user_id' => $request->user_id,
            'paket_id' => $paket->id,
            'nama_paket' => $paket->nama,
            'harga' => $paket->harga,
            'metode_pembayaran' => $request->metode_pembayaran ?? 'Pemberian Akses Admin',
            'status' => 'aktif',
            'mulai_pada' => $mulai,
            'berakhir_pada' => $berakhir,
            'catatan_admin' => $request->catatan_admin ?? 'Ditambahkan secara manual oleh Administrator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('status', 'Akses langganan berhasil diberikan kepada pengguna!');
    }
}
