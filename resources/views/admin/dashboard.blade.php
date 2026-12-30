@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('breadcrumb-parent', 'Utama')
@section('breadcrumb-current', 'Dashboard')

@section('admin-content')
<div class="role-dashboard">

    <x-dashboard.intro role="Administrasi sekolah" heading="Ringkasan operasional" :term="$tahunAktif?->nama_lengkap ?? 'Belum ada tahun ajaran aktif'">
        <p>Pantau data sekolah, kehadiran, dan nilai yang perlu difinalisasi.</p>
        <x-slot:actions>
            <a class="dash-button dash-button-accent" href="{{ route('admin.nilai.laporan') }}"><x-siakad-icon name="report" /> Laporan nilai</a>
        </x-slot:actions>
    </x-dashboard.intro>

    <x-dashboard.metrics label="Statistik sekolah" :items="[
        ['label' => 'Siswa aktif', 'value' => number_format($stats['total_siswa'], 0, ',', '.'), 'href' => route('admin.siswa.index'), 'link' => 'Data siswa'],
        ['label' => 'Guru aktif', 'value' => number_format($stats['total_guru'], 0, ',', '.'), 'href' => route('admin.guru.index'), 'link' => 'Data guru'],
        ['label' => 'Rombongan belajar', 'value' => number_format($stats['total_kelas'], 0, ',', '.'), 'href' => route('admin.kelas.index'), 'link' => 'Data kelas'],
        ['label' => 'Nilai belum final', 'value' => number_format($nilaiMenunggu, 0, ',', '.'), 'alert' => $nilaiMenunggu > 0, 'detail' => $nilaiMenunggu > 0 ? 'Menunggu finalisasi' : 'Tidak ada yang tertunda'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <section class="lg:col-span-7 card">
            <div class="dash-panel-header"><h2>Pintasan administrasi</h2></div>
            <div class="dash-shortcuts">
                @foreach([
                    ['calendar', 'Tahun ajaran', 'Atur semester aktif', 'admin.tahun-ajaran.index'],
                    ['users', 'Tambah siswa', 'Daftarkan peserta didik', 'admin.siswa.create'],
                    ['users', 'Tambah guru', 'Daftarkan tenaga pendidik', 'admin.guru.create'],
                    ['grid', 'Jadwal pelajaran', 'Atur jam dan ruang kelas', 'admin.jadwal.index'],
                ] as [$icon, $title, $description, $route])
                    <a href="{{ route($route) }}">
                        <span class="dash-shortcut-icon"><x-siakad-icon :name="$icon" /></span>
                        <span><strong>{{ $title }}</strong><small>{{ $description }}</small></span>
                        <x-siakad-icon name="diagonal" />
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Kehadiran Pekan Ini (5 cols) --}}
        <div class="lg:col-span-5 card">
            <div class="card-header">
                <div>
                    <h2 class="text-sm font-bold font-display text-slate-900 tracking-tight">Presensi pekan ini</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Catatan hadir dan alpa minggu ini</p>
                </div>
                <a href="{{ route('admin.absensi.rekap') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                    Rekap
                </a>
            </div>
            <div class="card-body">
                @php
                    $totalCatatan = $totalHadir + $totalAlpa;
                    $persenHadir = $totalCatatan > 0 ? round(($totalHadir / $totalCatatan) * 100, 1) : 0;
                @endphp

                <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
                    <div class="p-3 rounded-lg bg-emerald-50/50 border border-emerald-100">
                        <p class="text-[11px] font-semibold text-emerald-800 uppercase tracking-wider">Hadir Terdata</p>
                        <p class="text-2xl font-bold font-display text-emerald-700 tabular-nums mt-1">{{ number_format($totalHadir, 0, ',', '.') }}</p>
                        <p class="text-[11px] text-emerald-600 mt-0.5">Sesi pertemuan</p>
                    </div>
                    <div class="p-3 rounded-lg bg-rose-50/50 border border-rose-100">
                        <p class="text-[11px] font-semibold text-rose-800 uppercase tracking-wider">Alpa (Tanpa Keterangan)</p>
                        <p class="text-2xl font-bold font-display text-rose-700 tabular-nums mt-1">{{ number_format($totalAlpa, 0, ',', '.') }}</p>
                        <p class="text-[11px] text-rose-600 mt-0.5">Sesi tidak hadir</p>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="flex items-center justify-between text-xs font-medium text-slate-700 mb-1.5">
                        <span>Rasio Kehadiran</span>
                        <span class="font-bold font-mono">{{ $totalCatatan > 0 ? $persenHadir . '%' : 'Belum Ada Data' }}</span>
                    </div>
                    <div class="h-2 rounded-full bg-slate-100 overflow-hidden flex" aria-hidden="true">
                        @if($totalCatatan > 0)
                            <div class="bg-emerald-600 h-full transition-all duration-300" style="width: {{ $persenHadir }}%"></div>
                            <div class="bg-rose-500 h-full transition-all duration-300" style="width: {{ 100 - $persenHadir }}%"></div>
                        @else
                            <div class="bg-slate-200 h-full w-full"></div>
                        @endif
                    </div>
                    <p class="text-[11px] text-slate-500 mt-2">
                        @if($totalCatatan > 0)
                            Dihitung dari {{ number_format($totalCatatan, 0, ',', '.') }} total log presensi kelas minggu ini.
                        @else
                            Belum ada rekap presensi terinput pada pekan ini.
                        @endif
                    </p>
                </div>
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
                        <h2 class="text-sm font-bold font-display text-slate-900">Pengumuman Sekolah</h2>
                        <p class="text-[11px] text-slate-500">Maklumat dan informasi resmi aktif</p>
                    </div>
                </div>
                <a href="{{ route('admin.pengumuman.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                    Kelola Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($pengumumans as $p)
                    <div class="py-2.5 flex items-start justify-between gap-3 first:pt-0 last:pb-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $p->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $p->is_aktif ? 'Aktif' : 'Draf' }}
                                </span>
                                <span class="text-[10px] text-slate-400">Target: <strong class="text-slate-600 capitalize">{{ $p->target }}</strong></span>
                            </div>
                            <p class="text-xs font-bold text-slate-900 mt-1 line-clamp-1">{{ $p->judul }}</p>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ Str::limit(strip_tags($p->konten), 80) }}</p>
                        </div>
                        <a href="{{ route('admin.pengumuman.edit', $p) }}" class="text-[11px] font-semibold text-slate-500 hover:text-navy-900 shrink-0">
                            Edit
                        </a>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-slate-400">
                        Belum ada pengumuman yang diterbitkan.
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
                        <p class="text-[11px] text-slate-500">Jadwal penting dan libur mendatang</p>
                    </div>
                </div>
                <a href="{{ route('admin.kalender.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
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
                        Tidak ada agenda terdekat yang dijadwalkan.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
