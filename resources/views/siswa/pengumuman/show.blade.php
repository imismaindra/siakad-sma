@extends('layouts.siswa')

@section('title', $pengumuman->judul)

@section('breadcrumb-parent', 'Pengumuman')
@section('breadcrumb-current', 'Detail')

@section('siswa-content')
<div class="max-w-3xl mx-auto space-y-6 animate-fade-in-up">

    {{-- Back Bar --}}
    <div>
        <a href="{{ route('siswa.pengumuman.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Pengumuman
        </a>
    </div>

    {{-- Announcement Card --}}
    <article class="rounded-[2rem] bg-white p-6 sm:p-10 shadow-[0_24px_60px_-30px_rgba(15,37,87,0.3)] ring-1 ring-black/5 space-y-6">
        <header class="space-y-3 pb-6 border-b border-slate-100">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $pengumuman->target === 'kelas' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                    {{ $pengumuman->target === 'kelas' ? 'Khusus Kelas ' . ($pengumuman->kelas?->nama_kelas ?? '') : 'Pengumuman Sekolah' }}
                </span>
                <span class="text-xs text-slate-400">·</span>
                <span class="text-xs text-slate-500 font-medium">
                    {{ $pengumuman->published_at_formatted }}
                </span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold font-display text-navy-900 leading-tight">
                {{ $pengumuman->judul }}
            </h1>

            <div class="flex items-center gap-3 pt-2">
                <div class="w-9 h-9 rounded-full bg-navy-800 text-white font-semibold text-xs flex items-center justify-center">
                    {{ strtoupper(substr($pengumuman->pembuat?->name ?? 'S', 0, 2)) }}
                </div>
                <div>
                    <p class="text-xs font-semibold text-navy-900">{{ $pengumuman->pembuat?->name ?? 'Pihak Sekolah' }}</p>
                    <p class="text-[10px] text-slate-400">Pemberitahuan Resmi</p>
                </div>
            </div>
        </header>

        @include('shared._pengumuman_konfirmasi')

        {{-- Featured Image / Foto Pengumuman --}}
        @if($pengumuman->gambar_url)
            <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 shadow-xs">
                <img src="{{ $pengumuman->gambar_url }}" alt="{{ $pengumuman->judul }}" class="w-full max-h-96 object-contain" />
            </div>
        @endif

        {{-- Body --}}
        <div class="prose prose-slate max-w-none text-sm text-slate-700 leading-relaxed space-y-4 whitespace-pre-line font-normal">
            {{ $pengumuman->konten }}
        </div>

        @include('shared._pengumuman_lampiran')
    </article>

</div>
@endsection
