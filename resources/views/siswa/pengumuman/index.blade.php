@extends('layouts.siswa')

@section('title', 'Pengumuman Sekolah')

@section('breadcrumb-parent', 'Portal Siswa')
@section('breadcrumb-current', 'Pengumuman')

@section('siswa-content')
<div class="space-y-6 animate-fade-in-up">

    {{-- Page Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="inline-flex rounded-full bg-white px-3 py-1 text-[10px] font-medium uppercase tracking-[0.2em] text-navy-800 ring-1 ring-black/5">Pemberitahuan</p>
            <h1 class="page-title font-display !text-3xl mt-3">Pengumuman & Agenda.</h1>
            <p class="page-subtitle">Informasi akademik, jadwal ujian, dan edaran kegiatan resmi untuk kelas Anda.</p>
        </div>
    </div>

    @include('shared._pengumuman_daftar', [
        'indexRoute' => route('siswa.pengumuman.index'),
        'showRouteName' => 'siswa.pengumuman.show',
        'searchPlaceholder' => 'Cari judul pengumuman...',
        'emptyTitle' => 'Belum Ada Pengumuman Aktif',
        'emptyText' => 'Tidak ada pengumuman aktif yang ditujukan untuk Anda atau kelas Anda saat ini.',
    ])

</div>
@endsection
