@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')

@section('breadcrumb-parent', 'Utama')
@section('breadcrumb-current', 'Dashboard')

@section('siswa-content')
<div class="role-dashboard">

    <x-dashboard.intro role="Portal siswa" :heading="'Halo, '.$siswa->nama_lengkap" :term="$tahunAktif?->nama_lengkap">
        <p>Kelas {{ $siswa->kelas?->nama_kelas ?? 'belum ditentukan' }} · NIS {{ $siswa->nis }}</p>
        <x-slot:actions>
            <a class="dash-button dash-button-accent" href="{{ route('siswa.absensi.scan') }}"><x-siakad-icon name="scan" /> Pindai QR</a>
            <a class="dash-button dash-button-outline" href="{{ route('siswa.nilai') }}">Lihat nilai</a>
        </x-slot:actions>
    </x-dashboard.intro>

    @if($rekapAbsensi)
        @php
            $total = array_sum($rekapAbsensi);
            $kehadiran = $rekapAbsensi + [
                'total' => $total,
                'persen' => $total ? round($rekapAbsensi['hadir'] / $total * 100, 1) : 0,
            ];
        @endphp
        <x-dashboard.attendance :stats="$kehadiran" :href="route('siswa.absensi')" description="Semester aktif" />
    @endif

    {{-- Main 2-Column Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <section class="lg:col-span-8 card dash-schedule" aria-labelledby="agenda-siswa">
            <div class="dash-panel-header">
                <div><h2 id="agenda-siswa">Jadwal pelajaran hari ini</h2><p>{{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p></div>
                <a href="{{ route('siswa.jadwal') }}" class="dash-link">Jadwal mingguan <x-siakad-icon name="arrow" /></a>
            </div>
            @if(count($jadwalHariIni))
                <ol class="dash-agenda">
                    @foreach($jadwalHariIni as $lesson)
                        <x-dashboard.lesson :$lesson :context="$lesson->guru->nama_lengkap" />
                    @endforeach
                </ol>
            @else
                <x-dashboard.empty>Tidak ada jadwal belajar hari ini.</x-dashboard.empty>
            @endif
        </section>

        {{-- Right: Recent Grades (4 cols) --}}
        <div class="lg:col-span-4 card flex flex-col justify-between">
            <div>
                <div class="card-header">
                    <div>
                        <h2 class="text-sm font-bold font-display text-slate-900 tracking-tight">Nilai Rapor Terkini</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Penilaian akhir semester aktif</p>
                    </div>
                </div>

                <div class="p-4 space-y-2.5">
                    @forelse($nilaiTerbaru as $n)
                        <div class="flex items-center justify-between p-2.5 rounded-lg border border-slate-200/80 bg-slate-50/50 hover:bg-white hover:border-slate-300 transition-colors">
                            <div class="min-w-0 pr-2">
                                <p class="font-bold text-xs text-slate-900 truncate" title="{{ $n->mataPelajaran->nama }}">
                                    {{ $n->mataPelajaran->nama }}
                                </p>
                                <p class="text-[10px] text-slate-400 font-mono mt-0.5">KKM: {{ $n->mataPelajaran->kkm }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-bold font-mono text-sm text-slate-900">{{ $n->nilai_akhir }}</span>
                                <span class="ml-1 text-[11px] font-bold px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $n->predikat }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400 text-xs italic text-center py-8">Belum ada nilai terpublikasi.</p>
                    @endforelse
                </div>
            </div>

            <div class="p-4 pt-0">
                <a href="{{ route('siswa.nilai') }}" class="btn-secondary w-full justify-center text-xs font-semibold">
                    Buka Rapor Lengkap
                </a>
            </div>
        </div>

    </div>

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
                        <h2 class="text-sm font-bold font-display text-slate-900">Pengumuman & Informasi Siswa</h2>
                        <p class="text-[11px] text-slate-500">Pemberitahuan resmi sekolah & kelas Anda</p>
                    </div>
                </div>
                <a href="{{ route('siswa.pengumuman.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($pengumumans as $p)
                    <div class="py-2.5 flex items-start justify-between gap-3 first:pt-0 last:pb-0">
                        <div class="min-w-0 flex-1">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold {{ $p->target === 'kelas' ? 'bg-purple-50 text-purple-700' : 'bg-blue-50 text-blue-700' }}">
                                {{ $p->target === 'kelas' ? 'Kelas Anda' : 'Sekolah' }}
                            </span>
                            <p class="text-xs font-bold text-slate-900 mt-1 line-clamp-1">{{ $p->judul }}</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">{{ $p->published_at ? $p->published_at->locale('id')->isoFormat('D MMM YYYY') : '' }}</p>
                        </div>
                        <a href="{{ route('siswa.pengumuman.show', $p) }}" class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 shrink-0">
                            Baca
                        </a>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-slate-400">
                        Belum ada pengumuman untuk Anda saat ini.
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
                        <p class="text-[11px] text-slate-500">Jadwal ujian, libur, dan kegiatan</p>
                    </div>
                </div>
                <a href="{{ route('siswa.kalender') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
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
