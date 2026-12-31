<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanGuruController extends Controller
{
    /**
     * Daftar pengumuman untuk Guru (target: semua, guru).
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $userId = Auth::id();

        $baseQuery = Pengumuman::aktif()
            ->whereIn('target', ['semua', 'guru'])
            ->with(['pembuat', 'respons' => fn ($q) => $q->where('user_id', $userId)])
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

        return view('guru.pengumuman.index', compact('pengumumans', 'pengumumanLewat', 'search'));
    }

    /**
     * Detail pengumuman guru.
     */
    public function show(Pengumuman $pengumuman)
    {
        $isAccessible = $pengumuman->is_aktif &&
            $pengumuman->published_at !== null &&
            in_array($pengumuman->target, ['semua', 'guru']);

        abort_unless($isAccessible, 404, 'Pengumuman tidak ditemukan atau tidak diperuntukkan bagi Guru.');

        $pengumuman->muatDetail(Auth::user());

        return view('guru.pengumuman.show', compact('pengumuman'));
    }
}
