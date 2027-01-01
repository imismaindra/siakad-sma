<?php

namespace App\Http\Controllers;

use App\Models\KalenderAkademik;
use App\Models\Pengumuman;
use App\Models\TahunAjaran;
use App\Services\KalenderAkademikService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KalenderAkademikSharedController extends Controller
{
    /**
     * Tampilan kalender akademik bagi Guru, Siswa, dan Orang Tua (F5-05).
     */
    public function index(Request $request, KalenderAkademikService $kalender)
    {
        $user = Auth::user();
        $tahunAktif = TahunAjaran::aktif()->first();

        // Tentukan layout berdasarkan peran aktif
        $roleLayout = match (true) {
            $user->isGuru() => 'guru',
            $user->isSiswa() => 'siswa',
            $user->isOrangTua() => 'orang-tua',
            default => 'admin',
        };

        // Jika Orang Tua, ambil data anak aktif untuk header context
        $activeSiswa = null;
        $siswas = collect();
        if ($user->isOrangTua() && $user->orangTua) {
            $siswas = $user->orangTua->siswas()->with('kelas')->get();
            $activeId = session('active_anak_id');
            $activeSiswa = $siswas->firstWhere('id', $activeId) ?? $siswas->first();
        }

        $viewName = match ($roleLayout) {
            'guru' => 'guru.kalender',
            'siswa' => 'siswa.kalender',
            'orang-tua' => 'orang-tua.kalender',
            default => 'admin.kalender.index',
        };

        $dataKalender = $kalender->dataBulanan(
            $request,
            KalenderAkademik::forUser($user)->with('tahunAjaran'),
            Pengumuman::forUser($user),
            $roleLayout === 'admin' ? 'admin.pengumuman.edit' : "{$roleLayout}.pengumuman.show",
        );

        return view($viewName, $dataKalender + compact('tahunAktif', 'roleLayout', 'activeSiswa', 'siswas'));
    }
}
