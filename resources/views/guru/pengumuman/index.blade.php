@extends('layouts.guru')

@section('title', 'Pengumuman Sekolah')

@section('breadcrumb-parent', 'Informasi')
@section('breadcrumb-current', 'Pengumuman')

@section('guru-content')
<div class="space-y-6 animate-fade-in-up">

    {{-- Page Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="inline-flex rounded-full bg-white px-3 py-1 text-[10px] font-medium uppercase tracking-[0.2em] text-navy-800 ring-1 ring-black/5">Warta Pendidik</p>
            <h1 class="page-title font-display !text-3xl mt-3">Pengumuman Sekolah.</h1>
            <p class="page-subtitle">Informasi kedinasan, agenda rapat dewan guru, dan edaran resmi dari pihak manajemen sekolah.</p>
        </div>
    </div>

    @include('shared._pengumuman_daftar', [
        'indexRoute' => route('guru.pengumuman.index'),
        'showRouteName' => 'guru.pengumuman.show',
        'searchPlaceholder' => 'Cari topik atau kata kunci pengumuman...',
        'emptyTitle' => 'Tidak Ada Pengumuman Aktif',
        'emptyText' => 'Belum ada pengumuman terbaru atau acara mendatang yang diterbitkan untuk saat ini.',
    ])

</div>
@endsection
