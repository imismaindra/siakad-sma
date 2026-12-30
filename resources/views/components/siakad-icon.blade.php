@props(['name'])

<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
    @switch($name)
        @case('mark') <path d="M12 6.5C9.5 4.5 6.5 4 3.5 5v12c3-1 6-.5 8.5 1.5 2.5-2 5.5-2.5 8.5-1.5V5c-3-1-6-.5-8.5 1.5Zm0 0v12M7 9l2 .5m6 0 2-.5M7 12l2 .5m6 0 2-.5"/> @break
        @case('arrow') <path d="M4 12h15m-6-6 6 6-6 6"/> @break
        @case('diagonal') <path d="M6 18 18 6M8 6h10v10"/> @break
        @case('down') <path d="M6 9l6 6 6-6"/> @break
        @case('menu') <path d="M4 7h16M4 12h16M4 17h16"/> @break
        @case('grid') <rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/> @break
        @case('calendar') <rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M7.5 3.5v3m9-3v3m-13 3.5h17m-12 4h2m3 0h2m-7 3h2"/> @break
        @case('scan') <path d="M8 4H4v4m12-4h4v4M4 16v4h4m12-4v4h-4M8 8h3v3H8zm5 5h3v3h-3zm0-5h3m-8 8h2"/> @break
        @case('report') <path d="M7 3.5h7l4 4v13H6V3.5h1Zm7 0v4h4M9 12h6m-6 4h6"/> @break
        @case('users') <circle cx="10" cy="8" r="3"/><path d="M4 19v-1a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v1m0-14a3 3 0 0 1 0 6m2 3a4 4 0 0 1 2 4v1"/> @break
        @case('check') <path d="m5 12 4 4 10-10"/> @break
        @case('lock') <rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/> @break
    @endswitch
</svg>
