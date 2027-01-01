@php($tag = $ev->pengumuman_url ? 'a' : 'button')

<{{ $tag }}
    @if($ev->pengumuman_url)
        href="{{ $ev->pengumuman_url }}"
    @else
        type="button" @click="showDetail({{ \Illuminate\Support\Js::from($ev) }})"
    @endif
    class="w-full text-left px-2 py-1 rounded text-[11px] font-medium truncate block cursor-pointer transition-transform hover:scale-[1.02] border {{ $ev->badge_class }}"
    title="{{ $ev->judul }} ({{ $ev->waktu_formatted }})">
    <span class="inline-block w-1.5 h-1.5 rounded-full mr-1 {{ $ev->dot_color_class }}"></span>
    {{ $ev->judul }}
    @if($ev->dokumen)
        <span class="ml-1 text-[10px]">📎</span>
    @endif
</{{ $tag }}>
