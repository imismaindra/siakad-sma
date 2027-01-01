<?php

namespace App\Services;

use App\Models\KalenderAkademik;
use App\Models\Pengumuman;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class KalenderAkademikService
{
    public function dataBulanan(Request $request, Builder $agenda, Builder $pengumuman, string $ruteDetail): array
    {
        $hariIni = now('Asia/Jakarta');
        $bulan = (int) $request->query('bulan', $hariIni->month);
        $tahun = (int) $request->query('tahun', $hariIni->year);
        $kategori = $request->query('kategori');
        $viewMode = $request->query('mode') === 'list' ? 'list' : 'grid';
        $currentDate = Carbon::create($tahun, $bulan, 1, 0, 0, 0, 'Asia/Jakarta');
        $prevDate = $currentDate->copy()->subMonth();
        $nextDate = $currentDate->copy()->addMonth();

        $awal = $currentDate->copy();
        $akhir = $currentDate->copy()->endOfMonth();
        if ($viewMode === 'grid') {
            $awal->startOfWeek(Carbon::MONDAY);
            $akhir->endOfWeek(Carbon::SUNDAY);
        }

        $events = collect();
        if ($kategori !== 'pengumuman') {
            $events = $agenda->when($kategori, fn (Builder $q) => $q->where('kategori', $kategori))
                ->rentang($awal->toDateString(), $akhir->toDateString())
                ->orderBy('tanggal_mulai')
                ->orderBy('id')
                ->get()
                ->toBase();
        }

        if (! $kategori || $kategori === 'pengumuman') {
            $acara = $pengumuman->acaraTerbit()
                ->where('acara_pada', '>=', $awal->copy()->utc())
                ->where('acara_pada', '<', $akhir->copy()->addDay()->startOfDay()->utc())
                ->orderBy('acara_pada')
                ->orderBy('id')
                ->get(['id', 'judul', 'target', 'acara_pada'])
                ->map(function (Pengumuman $item) use ($ruteDetail) {
                    $waktu = $item->acara_pada->copy()->setTimezone('Asia/Jakarta');

                    return (new KalenderAkademik([
                        'judul' => $item->judul,
                        'kategori' => 'pengumuman',
                        'tanggal_mulai' => $waktu->toDateString(),
                        'jam_mulai' => $waktu->format('H:i'),
                        'target' => $item->target,
                        'is_aktif' => true,
                        'is_libur' => false,
                    ]))->forceFill(['pengumuman_url' => route($ruteDetail, $item)]);
                });
            $events = $events->concat($acara);
        }

        $events = $events->sortBy(fn (KalenderAkademik $item) => $item->tanggal_mulai_input . ' ' . $item->jam_mulai)->values();
        $calendarData = null;

        if ($viewMode === 'list') {
            $page = LengthAwarePaginator::resolveCurrentPage();
            $events = (new LengthAwarePaginator($events->forPage($page, 15), $events->count(), 15, $page, [
                'path' => $request->url(),
            ]))->withQueryString();
        } else {
            $calendarData = $this->buildMonthlyCalendar($bulan, $awal, $akhir, $events);
        }

        return compact('events', 'calendarData', 'bulan', 'tahun', 'kategori', 'viewMode', 'currentDate', 'prevDate', 'nextDate', 'hariIni');
    }

    private function buildMonthlyCalendar(int $bulan, Carbon $awal, Carbon $akhir, Collection $events): array
    {
        $weeks = [];
        $current = $awal->copy();

        while ($current <= $akhir) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $tanggal = $current->toDateString();
                $matchingEvents = $events->filter(fn (KalenderAkademik $item) =>
                    $tanggal >= $item->tanggal_mulai_input
                    && $tanggal <= ($item->tanggal_selesai_input ?? $item->tanggal_mulai_input)
                    && ! ($item->lewati_akhir_pekan && $current->isWeekend())
                );

                $week[] = [
                    'date' => $current->copy(),
                    'dayNumber' => $current->day,
                    'isCurrentMonth' => $current->month === $bulan,
                    'isToday' => $current->isToday(),
                    'isSunday' => $current->isSunday(),
                    'isSaturday' => $current->isSaturday(),
                    'events' => $matchingEvents,
                ];
                $current->addDay();
            }
            $weeks[] = $week;
        }

        return $weeks;
    }
}
