@props(['href' => null])

@php($tag = $href ? 'a' : 'span')
<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->class('siakad-brand') }}>
    <span class="siakad-brand-mark"><x-siakad-icon name="mark" /></span>
    <span>SIAKAD <span class="siakad-brand-level">SMA</span></span>
</{{ $tag }}>
