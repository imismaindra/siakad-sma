{{-- Search Toolbar --}}
<form action="{{ $indexRoute }}" method="GET" class="rounded-2xl bg-white p-2 shadow-xs border border-slate-200/80">
    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 p-1">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ $searchPlaceholder ?? 'Cari topik atau kata kunci pengumuman...' }}"
                class="w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 pl-11 pr-4 text-sm font-medium text-navy-900 placeholder:text-slate-400 focus:border-gold-500 focus:ring-gold-500" />
        </div>
        <button type="submit" class="rounded-xl bg-navy-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-navy-900 transition-colors cursor-pointer">
            Cari
        </button>
        @if(request()->filled('search'))
            <a href="{{ $indexRoute }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-navy-800 ring-1 ring-slate-200 hover:bg-slate-50 transition-colors">
                Reset
            </a>
        @endif
    </div>
</form>

{{-- Prioritized Active & Upcoming Announcements --}}
<div class="space-y-3">
    @forelse($pengumumans as $item)
        @include('shared._pengumuman_kartu', ['item' => $item, 'showRouteName' => $showRouteName])
    @empty
        <div class="rounded-2xl bg-white border border-slate-200/80 p-10 text-center text-slate-500">
            <div class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
            </div>
            <p class="text-sm font-semibold text-slate-700">{{ $emptyTitle ?? 'Belum Ada Pengumuman Aktif' }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $emptyText ?? 'Belum ada pengumuman atau acara mendatang untuk ditampilkan saat ini.' }}</p>
        </div>
    @endforelse
</div>

@if($pengumumans->hasPages())
    <div class="mt-4">
        {{ $pengumumans->links() }}
    </div>
@endif

{{-- Collapsed Archive: Past Events --}}
@if($pengumumanLewat->isNotEmpty())
    <section class="rounded-2xl border border-slate-200/90 bg-white overflow-hidden"
        x-data="{ open: @js(request()->filled('search') && $pengumumans->isEmpty()) }">
        <button type="button" @click="open = !open" :aria-expanded="String(open)"
            class="w-full px-5 py-3.5 flex items-center justify-between gap-3 text-left bg-slate-50/70 hover:bg-slate-100/70 transition-colors cursor-pointer">
            <div class="flex items-center gap-3 min-w-0">
                <span class="inline-flex h-7 min-w-7 px-2 items-center justify-center rounded-full bg-slate-200 text-xs font-bold text-slate-700 tabular-nums">
                    {{ $pengumumanLewat->count() }}
                </span>
                <div class="min-w-0">
                    <h2 class="text-sm font-bold font-display text-slate-800">Acara yang Sudah Lewat</h2>
                    <p class="text-xs text-slate-500">Ditutup otomatis agar acara yang sedang berjalan dan akan datang tetap di atas.</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 shrink-0">
                <span x-text="open ? 'Tutup' : 'Tampilkan'">Tampilkan</span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                </svg>
            </span>
        </button>

        <div x-show="open" x-cloak x-transition class="p-4 space-y-3 border-t border-slate-200/80 bg-slate-50/30">
            @foreach($pengumumanLewat as $item)
                @include('shared._pengumuman_kartu', ['item' => $item, 'showRouteName' => $showRouteName])
            @endforeach
        </div>
    </section>
@endif
