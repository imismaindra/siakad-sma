@props(['stats', 'href', 'description'])

<section class="dash-attendance" aria-labelledby="dashboard-attendance">
    <div class="dash-panel-header">
        <div>
            <h2 id="dashboard-attendance">Ringkasan kehadiran</h2>
            <p>{{ $description }}</p>
        </div>
        <a href="{{ $href }}" class="dash-link">Riwayat <x-siakad-icon name="arrow" /></a>
    </div>
    <x-dashboard.metrics featured label="Statistik kehadiran" :items="[
        ['label' => 'Tingkat hadir', 'value' => $stats['total'] ? $stats['persen'].'%' : '—', 'detail' => $stats['total'] ? $stats['hadir'].' dari '.$stats['total'].' sesi' : 'Belum ada catatan'],
        ['label' => 'Hadir', 'value' => $stats['hadir']],
        ['label' => 'Sakit', 'value' => $stats['sakit']],
        ['label' => 'Izin', 'value' => $stats['izin']],
        ['label' => 'Alpa', 'value' => $stats['alpa'], 'alert' => $stats['alpa'] > 0],
    ]" />
</section>
