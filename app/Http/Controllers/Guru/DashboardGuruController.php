<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\JadwalPelajaran;
use App\Models\KalenderAkademik;
use App\Models\Pengumuman;
use App\Models\SesiAbsensiQr;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $guru = $user->guru;

        if (! $guru) {
            abort(403, 'Profil guru tidak ditemukan.');
        }

        $tahunAktif = TahunAjaran::aktif()->first();
        $hari = now()->locale('id')->isoFormat('dddd'); // Senin, Selasa, dst
        // Map isoFormat ke enum database
        $hariMap = [
            'Minggu' => null,
            'Senin' => 'Senin',
            'Selasa' => 'Selasa',
            'Rabu' => 'Rabu',
            'Kamis' => 'Kamis',
            'Jumat' => 'Jumat',
            'Sabtu' => 'Sabtu',
        ];
        $hariDb = $hariMap[$hari] ?? null;

        // Jadwal hari ini
        $jadwalHariIni = [];
        if ($hariDb && $tahunAktif) {
            $jadwalHariIni = JadwalPelajaran::with(['kelas.jurusan', 'mataPelajaran'])
                ->where('guru_id', $guru->id)
                ->where('tahun_ajaran_id', $tahunAktif->id)
                ->where('hari', $hariDb)
                ->orderBy('jam_mulai')
                ->get();
        }

        $jadwalIds = collect($jadwalHariIni)->pluck('id');
        $presensiHariIni = Absensi::whereIn('jadwal_pelajaran_id', $jadwalIds)
            ->whereDate('tanggal', today())
            ->orderBy('id')
            ->get()
            ->unique('jadwal_pelajaran_id')
            ->keyBy('jadwal_pelajaran_id');
        $sesiQrHariIni = SesiAbsensiQr::whereIn('jadwal_pelajaran_id', $jadwalIds)
            ->whereDate('tanggal', today())
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get()
            ->unique('jadwal_pelajaran_id')
            ->keyBy('jadwal_pelajaran_id');
        $belumAbsen = collect($jadwalHariIni)->reject(
            fn (JadwalPelajaran $jadwal) => $presensiHariIni->has($jadwal->id)
        );

        // Statistik bulan ini
        $totalSesiMengajar = Absensi::where('guru_id', $guru->id)
            ->whereMonth('tanggal', now()->month)
            ->count();

        // F5: Pengumuman & Agenda Guru
        $pengumumans = Pengumuman::aktif()
            ->whereIn('target', ['semua', 'guru'])
            ->latest('published_at')
            ->take(4)
            ->get();

        $upcomingEvents = KalenderAkademik::forUser($user)
            ->where('tanggal_mulai', '>=', today()->startOfDay())
            ->orderBy('tanggal_mulai')
            ->take(4)
            ->get();

        return view('guru.dashboard', compact(
            'guru',
            'tahunAktif',
            'jadwalHariIni',
            'belumAbsen',
            'presensiHariIni',
            'sesiQrHariIni',
            'totalSesiMengajar',
            'pengumumans',
            'upcomingEvents'
        ));
    }

    /**
     * Tampilkan jadwal mengajar guru ini.
     */
    public function jadwal()
    {
        $user = Auth::user();
        $guru = $user->guru;

        if (! $guru) {
            abort(403, 'Profil guru tidak ditemukan.');
        }

        $tahunAktif = TahunAjaran::aktif()->first();

        $jadwals = [];
        if ($tahunAktif) {
            $jadwals = JadwalPelajaran::with(['mataPelajaran', 'kelas.jurusan'])
                ->where('guru_id', $guru->id)
                ->where('tahun_ajaran_id', $tahunAktif->id)
                ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');
        }

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('guru.jadwal', compact('guru', 'jadwals', 'hariList', 'tahunAktif'));
    }
}
