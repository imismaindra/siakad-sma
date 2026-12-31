@extends('layouts.orang-tua')

@section('title', 'Pengumuman Sekolah')
@section('breadcrumb-parent', 'Informasi Sekolah')
@section('breadcrumb-current', 'Pengumuman')

@section('orang-tua-content')
<div class="space-y-6 animate-fade-in-up">

    {{-- Child Selector & Active Banner --}}
    @include('orang-tua._anak_selector')

    {{-- Header --}}
    <div class="page-header flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="page-title font-display">Pengumuman & Informasi Sekolah</h1>
            <p class="page-subtitle">Informasi akademik resmi sekolah untuk wali murid dan kelas {{ $activeSiswa->kelas?->nama_kelas ?? '-' }}</p>
        </div>
        <div>
            <span class="badge badge-gold px-3 py-1.5 text-xs font-bold uppercase tracking-wider">
                Informasi Terverifikasi
            </span>
        </div>
    </div>

    @include('shared._pengumuman_daftar', [
        'indexRoute' => route('orang-tua.pengumuman'),
        'showRouteName' => 'orang-tua.pengumuman.show',
        'searchPlaceholder' => 'Cari pengumuman sekolah atau kelas...',
        'emptyTitle' => 'Belum Ada Pengumuman Aktif',
        'emptyText' => 'Saat ini belum ada pengumuman aktif maupun acara mendatang untuk wali murid.',
    ])

</div>
@endsection
