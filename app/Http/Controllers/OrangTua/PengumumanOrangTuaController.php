<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanOrangTuaController extends Controller
{
    /**
     * Tampilkan daftar pengumuman untuk orang tua dan kelas anak aktif (F4-05).
     */
    public function index(Request $request)
    {
        $orangTua = Auth::user()->orangTua;
        if (! $orangTua) {
            return redirect()->route('orang-tua.dashboard');
        }

        $siswas = $orangTua->siswas()->with('kelas')->get();
        if ($siswas->isEmpty()) {
            return redirect()->route('orang-tua.dashboard');
        }

        $activeId = session('active_anak_id');
        $activeSiswa = $siswas->firstWhere('id', $activeId) ?? $siswas->first();
        $search = $request->get('search');
        $userId = Auth::id();

        $baseQuery = Pengumuman::aktif()
            ->where(function ($q) use ($activeSiswa) {
                $q->whereIn('target', ['semua', 'orang_tua']);
                if ($activeSiswa && $activeSiswa->kelas_id) {
                    $q->orWhere(function ($sub) use ($activeSiswa) {
                        $sub->where('target', 'kelas')->where('kelas_id', $activeSiswa->kelas_id);
                    });
                }
            })
            ->with(['pembuat', 'kelas', 'respons' => fn ($q) => $q->where('user_id', $userId)])
            ->withCount('lampiran')
            ->filterPencarian($search);

        $pengumumans = (clone $baseQuery)
            ->untukAktifDanMendatang()
            ->paginate(10)
            ->withQueryString();

        $pengumumanLewat = (clone $baseQuery)
            ->acaraSudahLewat()
            ->take(20)
            ->get();

        return view('orang-tua.pengumuman', compact('siswas', 'activeSiswa', 'pengumumans', 'pengumumanLewat', 'search'));
    }

    /**
     * Tampilkan detail pengumuman.
     */
    public function show(Pengumuman $pengumuman)
    {
        $orangTua = Auth::user()->orangTua;
        if (! $orangTua) {
            return redirect()->route('orang-tua.dashboard');
        }

        $siswas = $orangTua->siswas()->with('kelas')->get();
        $activeId = session('active_anak_id');
        $activeSiswa = $siswas->firstWhere('id', $activeId) ?? $siswas->first();

        // Verifikasi apakah pengumuman ini dapat diakses oleh orang tua / kelas anak
        $isAccessible = $pengumuman->is_aktif && $pengumuman->published_at !== null && (
            in_array($pengumuman->target, ['semua', 'orang_tua']) ||
            ($pengumuman->target === 'kelas' && $pengumuman->kelas_id && $siswas->contains('kelas_id', $pengumuman->kelas_id))
        );

        abort_unless($isAccessible, 404, 'Pengumuman tidak ditemukan atau tidak diperuntukkan bagi kelas anak Anda.');

        $pengumuman->muatDetail(Auth::user());

        return view('orang-tua.pengumuman-show', compact('siswas', 'activeSiswa', 'pengumuman'));
    }
}
