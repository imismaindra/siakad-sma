@extends('layouts.guru')

@section('title', 'Dashboard Guru')

@section('breadcrumb-parent', 'Utama')
@section('breadcrumb-current', 'Dashboard')

@section('guru-content')
<div class="role-dashboard">

    <x-dashboard.intro role="Ruang kerja guru" :heading="'Halo, '.$guru->nama_lengkap" :term="$tahunAktif?->nama_lengkap">
        <p>{{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
        <x-slot:actions>
            <a class="dash-button dash-button-accent" href="#agenda-mengajar"><x-siakad-icon name="scan" /> Presensi hari ini</a>
            <a class="dash-button dash-button-outline" href="{{ route('guru.nilai.index') }}">Input nilai</a>
        </x-slot:actions>
    </x-dashboard.intro>

    <x-dashboard.metrics label="Ringkasan tugas mengajar" :items="[
        ['label' => 'Jadwal hari ini', 'value' => count($jadwalHariIni), 'detail' => 'Sesi mengajar terjadwal'],
        ['label' => 'Belum dipresensi', 'value' => count($belumAbsen), 'alert' => count($belumAbsen) > 0, 'detail' => 'Dari jadwal hari ini'],
        ['label' => 'Presensi bulan ini', 'value' => $totalSesiMengajar, 'detail' => 'Sesi yang tercatat'],
    ]" />

    <section class="card dash-schedule" id="agenda-mengajar" aria-labelledby="agenda-mengajar-title">
        <div class="dash-panel-header">
            <h2 id="agenda-mengajar-title">Agenda mengajar hari ini</h2>
            <a href="{{ route('guru.jadwal') }}" class="dash-link">Jadwal mingguan <x-siakad-icon name="arrow" /></a>
        </div>
        @if(count($jadwalHariIni))
            <ol class="dash-agenda">
                @foreach($jadwalHariIni as $lesson)
                    @php
                        $sesiQr = $sesiQrHariIni->get($lesson->id);
                        $presensi = $presensiHariIni->get($lesson->id);
                    @endphp
                    <x-dashboard.lesson :$lesson :context="$lesson->kelas->nama_kelas">
                        @if($sesiQr)
                            <span class="dash-status dash-status-live">QR aktif</span>
                            <a href="{{ route('guru.absensi.qr.show', $sesiQr) }}" class="dash-button dash-button-solid">Layar QR</a>
                        @elseif($presensi)
                            <span class="dash-status dash-status-done">Sudah dipresensi</span>
                            <a href="{{ route('guru.absensi.show', $presensi) }}" class="dash-button">Lihat detail</a>
                        @else
                            <span class="dash-status dash-status-pending">Belum dipresensi</span>
                            <form method="POST" action="{{ route('guru.absensi.qr.buka', $lesson) }}">
                                @csrf
                                <button type="submit" class="dash-button dash-button-solid"><x-siakad-icon name="scan" /> Buka QR</button>
                            </form>
                            <a href="{{ route('guru.absensi.create', $lesson) }}" class="dash-button">Manual</a>
                        @endif
                    </x-dashboard.lesson>
                @endforeach
            </ol>
        @else
            <x-dashboard.empty>Tidak ada jadwal mengajar hari ini.</x-dashboard.empty>
        @endif
    </section>

    {{-- Pengumuman & Agenda Akademik (F5) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Widget Pengumuman Sekolah --}}
        <div class="card p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold font-display text-slate-900">Pengumuman & Warta Guru</h2>
                        <p class="text-[11px] text-slate-500">Informasi kedinasan terbaru</p>
                    </div>
                </div>
                <a href="{{ route('guru.pengumuman.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($pengumumans as $p)
                    <div class="py-2.5 flex items-start justify-between gap-3 first:pt-0 last:pb-0">
                        <div class="min-w-0 flex-1">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold {{ $p->target === 'guru' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">
                                {{ $p->target === 'guru' ? 'Dewan Guru' : 'Semua' }}
                            </span>
                            <p class="text-xs font-bold text-slate-900 mt-1 line-clamp-1">{{ $p->judul }}</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">{{ $p->published_at ? $p->published_at->locale('id')->isoFormat('D MMM YYYY') : '' }}</p>
                        </div>
                        <a href="{{ route('guru.pengumuman.show', $p) }}" class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 shrink-0">
                            Baca
                        </a>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-slate-400">
                        Belum ada pengumuman terbaru untuk dewan guru.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Widget Agenda Kalender Akademik Terdekat --}}
        <div class="card p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-gold-50 text-gold-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold font-display text-slate-900">Agenda Kalender Terdekat</h2>
                        <p class="text-[11px] text-slate-500">Jadwal penting & kalender pendidikan</p>
                    </div>
                </div>
                <a href="{{ route('guru.kalender') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                    Lihat Kalender &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($upcomingEvents as $ev)
                    <div class="py-2.5 flex items-start justify-between gap-3 first:pt-0 last:pb-0">
                        <div class="min-w-0 flex-1">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold {{ $ev->badge_class }}">
                                {{ $ev->label_kategori }}
                            </span>
                            <p class="text-xs font-bold text-slate-900 mt-1 line-clamp-1">
                                {{ $ev->judul }}
                                @if($ev->dokumen)
                                    <span class="text-[10px] text-navy-700 ml-1" title="Ada Dokumen">📎</span>
                                @endif
                            </p>
                            <p class="text-[10px] text-slate-400 mt-0.5">
                                {{ $ev->periode_formatted }}
                                @if($ev->jam_mulai)
                                    · {{ $ev->waktu_formatted }}
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-slate-400">
                        Tidak ada agenda terdekat dalam waktu dekat.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
