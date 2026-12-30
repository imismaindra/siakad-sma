<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\KalenderAkademik;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $tahunAktif = TahunAjaran::aktif()->first();

        $stats = [
            'total_siswa' => Siswa::aktif()->count(),
            'total_guru' => Guru::aktif()->count(),
            'total_kelas' => $tahunAktif
                ? Kelas::where('tahun_ajaran_id', $tahunAktif->id)->count()
                : 0,
            'tahun_ajaran' => $tahunAktif,
        ];

        // Agregasi kehadiran minggu ini langsung di database (tanpa memuat seluruh model)
        $absensiCounts = DB::table('detail_absensis')
            ->join('absensis', 'detail_absensis.absensi_id', '=', 'absensis.id')
            ->whereBetween('absensis.tanggal', [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()])
            ->whereIn('detail_absensis.status', ['hadir', 'alpa'])
            ->select('detail_absensis.status', DB::raw('COUNT(*) as total'))
            ->groupBy('detail_absensis.status')
            ->pluck('total', 'status');

        $totalHadir = (int) ($absensiCounts['hadir'] ?? 0);
        $totalAlpa = (int) ($absensiCounts['alpa'] ?? 0);

        // Nilai yang belum dikunci per kelas aktif
        $nilaiMenunggu = $tahunAktif
            ? Nilai::where('tahun_ajaran_id', $tahunAktif->id)->where('is_final', false)->count()
            : 0;

        // F5: Pengumuman & Kalender di Dashboard Admin
        $pengumumans = Pengumuman::latest('published_at')->take(4)->get();
        $upcomingEvents = KalenderAkademik::aktif()
            ->where('tanggal_mulai', '>=', today()->startOfDay())
            ->orderBy('tanggal_mulai')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact('stats', 'totalHadir', 'totalAlpa', 'nilaiMenunggu', 'tahunAktif', 'pengumumans', 'upcomingEvents'));
    }
}
