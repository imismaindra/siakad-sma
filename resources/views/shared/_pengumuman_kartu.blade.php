@php
    $statusAcara = $item->statusAcara();
    $acaraWib = $item->acara_pada?->copy()->setTimezone('Asia/Jakarta')->locale('id');
    $respons = $item->relationLoaded('respons') ? $item->respons->first() : null;
    $targetLabel = match ($item->target) {
        'guru' => 'Khusus Dewan Guru',
        'siswa' => 'Seluruh Siswa',
        'orang_tua' => 'Khusus Orang Tua',
        'kelas' => 'Khusus Kelas ' . ($item->kelas?->nama_kelas ?? ''),
        default => 'Semua Komunitas',
    };
    $targetClass = match ($item->target) {
        'guru' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'kelas' => 'bg-purple-50 text-purple-700 border-purple-200',
        'orang_tua' => 'bg-amber-50 text-amber-800 border-amber-200',
        default => 'bg-blue-50 text-blue-700 border-blue-200',
    };
@endphp

<article class="group rounded-2xl border p-4 sm:p-5 transition-all hover:shadow-md {{ $statusAcara === 'sedang_berjalan' ? 'border-emerald-300 bg-emerald-50/30 shadow-xs' : ($statusAcara === 'sudah_lewat' ? 'border-slate-200/80 bg-slate-50/70' : 'border-slate-200/90 bg-white shadow-xs hover:border-[#28543e]/35') }}">
    <div class="flex items-start gap-3.5 sm:gap-4">
        @if($item->gambar_url)
            <a href="{{ route($showRouteName, $item) }}" class="w-20 h-20 sm:w-28 sm:h-28 shrink-0 rounded-xl overflow-hidden bg-slate-100 border border-slate-200/80 block">
                <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 {{ $statusAcara === 'sudah_lewat' ? 'grayscale-[25%]' : '' }}" />
            </a>
        @endif

        <div class="min-w-0 flex-1 space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-1.5">
                    @if($statusAcara === 'sedang_berjalan')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-600 text-white shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                            Sedang Berjalan
                        </span>
                    @elseif($statusAcara === 'akan_datang')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                            Akan Datang
                        </span>
                    @elseif($statusAcara === 'sudah_lewat')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200/80 text-slate-600">
                            Sudah Lewat
                        </span>
                    @endif

                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $targetClass }}">
                        {{ $targetLabel }}
                    </span>
                </div>

                @if($item->published_at)
                    <span class="text-[11px] text-slate-400 font-medium">
                        {{ $item->published_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY') }}
                    </span>
                @endif
            </div>

            <h2 class="text-base font-bold font-display text-navy-900 leading-snug line-clamp-2">
                <a href="{{ route($showRouteName, $item) }}" class="hover:text-[#28543e] transition-colors">
                    {{ $item->judul }}
                </a>
            </h2>

            <p class="text-xs sm:text-[13px] text-slate-600 line-clamp-2 leading-relaxed">
                {{ Str::limit(strip_tags($item->konten), 180) }}
            </p>

            <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-slate-500">
                    @if($acaraWib)
                        <span class="inline-flex items-center gap-1 font-semibold {{ $statusAcara === 'sudah_lewat' ? 'text-slate-500' : 'text-[#173e32]' }}">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                            Acara: {{ $acaraWib->isoFormat('D MMM YYYY · HH:mm') }} WIB
                        </span>

                        @if($respons)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full font-semibold {{ $respons->hadir ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                {{ $respons->hadir ? 'Konfirmasi: Hadir' : 'Konfirmasi: Tidak Hadir' }}
                            </span>
                        @elseif($item->konfirmasiDibuka())
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full font-semibold bg-[#eef3e8] text-[#173e32] border border-[#dce2d7]">
                                Konfirmasi dibuka
                            </span>
                        @endif
                    @endif

                    @if($item->dokumen_url || $item->lampiran_count)
                        <span class="inline-flex items-center gap-1 font-medium text-slate-600">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13"/></svg>
                            {{ $item->lampiran_count ? $item->lampiran_count . ' lampiran' : 'Lampiran' }}
                        </span>
                    @endif

                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        {{ $item->pembuat?->name ?? 'Admin Sekolah' }}
                    </span>
                </div>

                <a href="{{ route($showRouteName, $item) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-navy-800 hover:text-[#28543e] hover:underline shrink-0">
                    Baca Selengkapnya
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                </a>
            </div>
        </div>
    </div>
</article>
