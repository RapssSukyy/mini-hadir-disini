@props(['name'])
<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('clock') <circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/> @break
        @case('users') <circle cx="9" cy="8" r="3"/><path d="M3 19v-1a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v1m3 0h3v-1a4 4 0 0 0-3-3.9M16 5a3 3 0 0 1 0 6"/> @break
        @case('report') <path d="M5 3.5h10l4 4v13H5zM14.5 3.5V8H19m-10 8v-2m3 2v-4m3 4v-3"/> @break
        @case('logout') <path d="M11 5H5v14h6m-1-7h11m-4-4 4 4-4 4"/> @break
        @case('in') <path d="M14 5h5v14h-5M3 12h11m-4-4 4 4-4 4"/> @break
        @case('check') <path d="m5 12 5 5 9-10"/> @break
        @case('calendar') <rect x="4" y="6" width="16" height="14" rx="2"/><path d="M8 4v4m8-4v4M4 10h16m-11 5h2m3 0h1"/> @break
        @case('download') <path d="M12 4v11m-4-4 4 4 4-4M5 16v4h14v-4"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('search') <circle cx="10.5" cy="10.5" r="5.5"/><path d="m15 15 4 4"/> @break
        @case('arrow') <path d="M5 12h13m-5-5 5 5-5 5"/> @break
        @case('back') <path d="M19 12H6m5-5-5 5 5 5"/> @break
        @case('edit') <path d="m13 6 5 5M5 19l1-5L16 4l4 4-10 10z"/> @break
        @case('trash') <path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5"/> @break
        @case('filter') <path d="M4 6h16M7 12h10m-7 6h4"/> @break
        @case('alert') <circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v5m0 3.5h.01"/> @break
    @endswitch
</svg>
