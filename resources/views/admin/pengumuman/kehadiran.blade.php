@extends('layouts.admin')

@section('title', 'Rekap Kehadiran Pengumuman')
@section('breadcrumb-parent', 'Pengumuman')
@section('breadcrumb-current', 'Kehadiran')

@section('admin-content')
<div class="role-dashboard">
    <x-dashboard.intro role="Rekap kehadiran" :heading="$pengumuman->judul">
        <p>Acara {{ $pengumuman->acara_pada->copy()->setTimezone('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY · HH:mm') }} WIB</p>
        <p>{{ $ditutup ? 'Konfirmasi ditutup' : 'Batas konfirmasi' }} {{ $pengumuman->batas_respons_pada->copy()->setTimezone('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY · HH:mm') }} WIB</p>
        <x-slot:actions>
            <a href="{{ route('admin.pengumuman.index') }}" class="dash-button dash-button-outline">Daftar pengumuman</a>
            <a href="{{ route('admin.pengumuman.edit', $pengumuman) }}" class="dash-button dash-button-accent">Edit pengumuman</a>
        </x-slot:actions>
    </x-dashboard.intro>

    <x-dashboard.metrics label="Ringkasan konfirmasi penerima" :items="[
        ['label' => 'Hadir', 'value' => $ringkasan['hadir']],
        ['label' => 'Tidak hadir', 'value' => $ringkasan['tidak_hadir']],
        ['label' => 'Belum merespons', 'value' => $ringkasan['belum']],
    ]" />

    <section class="card" aria-labelledby="daftar-penerima">
        <div class="dash-panel-header">
            <div>
                <h2 id="daftar-penerima">Daftar penerima</h2>
                <p>{{ $ditutup ? 'Tanpa tanggapan sampai batas konfirmasi dihitung tidak hadir.' : 'Daftar ini diperbarui saat penerima menyimpan tanggapan.' }}</p>
            </div>
            <form action="{{ route('admin.pengumuman.kehadiran', $pengumuman) }}" method="GET" class="admin-filter flex flex-wrap items-center gap-2">
                <label for="status" class="sr-only">Status kehadiran</label>
                <select id="status" name="status" class="form-select w-auto! max-w-full">
                    <option value="">Semua status</option>
                    <option value="hadir" @selected($status === 'hadir')>Hadir</option>
                    <option value="tidak_hadir" @selected($status === 'tidak_hadir')>Tidak hadir</option>
                    <option value="belum" @selected($status === 'belum')>Belum merespons</option>
                </select>
                <button type="submit" class="dash-button">Terapkan</button>
            </form>
        </div>

        <ul class="divide-y divide-[#dce2d7] px-4">
            @forelse($penerima as $orang)
                @php
                    $label = match (true) {
                        (bool) $orang->pilihan => 'Hadir',
                        $orang->pilihan !== null => 'Tidak hadir',
                        $ditutup => 'Tidak hadir otomatis',
                        default => 'Belum merespons',
                    };
                @endphp
                <li class="grid gap-2 py-3 text-sm sm:grid-cols-2 sm:items-center">
                    <div class="min-w-0">
                        <strong class="break-words">{{ $orang->name }}</strong>
                        <p class="text-slate-600">{{ $orang->primaryRole()?->label() }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                        <span @class(['dash-status', 'dash-status-live' => (bool) $orang->pilihan, 'dash-status-pending' => $label !== 'Hadir'])>{{ $label }}</span>
                        @if($orang->merespons_pada)
                            <span class="text-xs text-slate-600">{{ \Carbon\CarbonImmutable::parse($orang->merespons_pada)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
                        @endif
                    </div>
                </li>
            @empty
                <li class="py-5 text-sm text-slate-600">Tidak ada penerima untuk filter ini.</li>
            @endforelse
        </ul>
        @if($penerima->hasPages())
            <div class="px-4 py-3">{{ $penerima->links() }}</div>
        @endif
    </section>
</div>
@endsection
