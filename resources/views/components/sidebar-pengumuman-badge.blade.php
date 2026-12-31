@php
    $unread = auth()->check()
        ? auth()->user()->unreadNotifications()->where('data->type', 'pengumuman_baru')->count()
        : 0;
@endphp

@if($unread > 0)
    <span class="sidebar-badge relative ml-auto mr-0.5 inline-flex shrink-0 items-center justify-center"
        aria-label="{{ $unread }} pengumuman belum dibaca">
        <span class="absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75 animate-ping motion-reduce:animate-none" aria-hidden="true"></span>
        <span class="relative inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-600 px-1.5 text-[10px] font-bold leading-none text-white shadow-sm ring-1 ring-white/25 tabular-nums">
            {{ $unread > 99 ? '99+' : $unread }}
        </span>
    </span>
@endif
