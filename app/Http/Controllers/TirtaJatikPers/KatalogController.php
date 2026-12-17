<?php

namespace App\Http\Controllers\TirtaJatikPers;

use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Models\TirtaJatikPers\Banner;
use App\Models\TirtaJatikPers\LanggananUser;
use App\Models\TirtaJatikPers\Naskah;
use App\Models\TirtaJatikPers\PaketLangganan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $sort = $request->query('sort', 'newest');

        $query = Naskah::with('penuliss')
            ->whereIn('status', ['Disetujui', 'Diterbitkan']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('sub_judul', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhere('sinopsis', 'like', "%{$search}%")
                    ->orWhereHas('penuliss', function ($qp) use ($search) {
                        $qp->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'title_asc':
                $query->orderBy('judul', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('judul', 'desc');
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $naskahs = $query->paginate(12)->withQueryString();

        $totalBuku = Naskah::whereIn('status', ['Disetujui', 'Diterbitkan'])->count();
        $totalPenulis = DB::table('penulis')->distinct('nama')->count('nama');
        if ($totalPenulis == 0) {
            $totalPenulis = DB::table('akun_pengguna')->where('role', 'penulis')->count();
        }

        $banners = Banner::where('is_active', true)->orderBy('urutan', 'asc')->get();

        $showLangganan = DB::table('settings')->where('key', 'show_langganan_katalog')->value('value') !== '0';
        $pakets = $showLangganan ? PaketLangganan::where('is_active', true)->orderBy('urutan', 'asc')->get() : collect();
        $hasActiveSubscription = $this->hasActiveAccess();
        $pendingLangganan = null;
        $riwayatLangganan = collect();
        $aktifLangganan = null;

        return view('tirta-jatik-pers.katalog.index', compact(
            'naskahs',
            'search',
            'sort',
            'totalBuku',
            'totalPenulis',
            'banners',
            'pakets',
            'hasActiveSubscription',
            'pendingLangganan',
            'riwayatLangganan',
            'aktifLangganan',
            'showLangganan'
        ));
    }

    public function show(Request $request, $id)
    {
        $buku = Naskah::with('penuliss')
            ->whereIn('status', ['Disetujui', 'Diterbitkan'])
            ->findOrFail($id);

        $hasActiveSubscription = $this->hasActiveAccess();
        $pendingLangganan = null;
        $riwayatLangganan = collect();
        $aktifLangganan = null;

        $showLangganan = DB::table('settings')->where('key', 'show_langganan_katalog')->value('value') !== '0';
        $pakets = $showLangganan ? PaketLangganan::where('is_active', true)->orderBy('urutan', 'asc')->get() : collect();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $buku->id,
                    'judul' => $buku->judul,
                    'sub_judul' => $buku->sub_judul,
                    'sinopsis' => $buku->sinopsis,
                    'isbn' => $buku->isbn ?? '978-623-XXX-XXX',
                    'foto_sampul' => $buku->foto_sampul ? asset('storage/' . $buku->foto_sampul) : null,
                    'file_naskah' => $hasActiveSubscription && $buku->file_naskah ? asset('storage/' . $buku->file_naskah) : null,
                    'is_locked' => !$hasActiveSubscription,
                    'tanggal_terbit' => $buku->updated_at ? $buku->updated_at->format('d M Y') : '-',
                    'penulis' => $buku->penuliss->map(function ($p) {
                        return [
                            'nama' => $p->nama,
                            'email' => $p->email,
                            'urutan' => $p->urutan,
                            'biodata' => $p->biodata,
                        ];
                    }),
                ],
            ]);
        }

        $bukuTerkait = Naskah::with('penuliss')
            ->whereIn('status', ['Disetujui', 'Diterbitkan'])
            ->where('id', '!=', $buku->id)
            ->latest()
            ->take(4)
            ->get();

        return view('tirta-jatik-pers.katalog.detail', compact(
            'buku',
            'bukuTerkait',
            'hasActiveSubscription',
            'pendingLangganan',
            'pakets',
            'riwayatLangganan',
            'aktifLangganan',
            'showLangganan'
        ));
    }

    public function unduhNaskah($id)
    {
        return redirect()->route('tirta-jatik-pers.katalog.show', $id)
            ->with('error', 'Pengunduhan naskah publik dinonaktifkan demi perlindungan hak cipta.');
    }

    public function liveSearch(Request $request)
    {
        $q = trim($request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([
                'status' => 'success',
                'results' => [],
                'count' => 0,
                'query' => $q,
            ]);
        }

        $books = Naskah::with('penuliss')
            ->whereIn('status', ['Disetujui', 'Diterbitkan'])
            ->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('sub_judul', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%")
                    ->orWhere('sinopsis', 'like', "%{$q}%")
                    ->orWhereHas('penuliss', function ($qp) use ($q) {
                        $qp->where('nama', 'like', "%{$q}%");
                    });
            })
            ->latest()
            ->limit(6)
            ->get();

        $results = $books->map(function ($item) {
            $penulisList = $item->penuliss ?? $item->penulis;
            $penulisUtama = ($penulisList && is_iterable($penulisList)) ? $penulisList->first() : null;
            $namaPenulis = ($penulisList && method_exists($penulisList, 'pluck'))
                ? $penulisList->pluck('nama')->join(', ')
                : ($penulisUtama->nama ?? 'Penulis Anonim');

            return [
                'id' => $item->id,
                'judul' => $item->judul,
                'penulis' => $namaPenulis,
                'isbn' => $item->isbn ?? 'ISBN Dalam Proses',
                'tahun' => $item->updated_at ? $item->updated_at->format('Y') : date('Y'),
                'cover_url' => $item->foto_sampul ? asset('storage/' . $item->foto_sampul) : null,
                'detail_url' => route('tirta-jatik-pers.katalog.show', $item->id),
            ];
        });

        return response()->json([
            'status' => 'success',
            'results' => $results,
            'count' => $results->count(),
            'query' => $q,
            'all_results_url' => route('tirta-jatik-pers.katalog', ['search' => $q]) . '#daftar-katalog',
        ]);
    }

    private function hasActiveAccess(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        if (in_array($user->role, [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value], true)) {
            return true;
        }

        return LanggananUser::where('user_id', $user->id)
            ->where('status', 'aktif')
            ->where('berakhir_pada', '>=', now())
            ->exists();
    }
}
