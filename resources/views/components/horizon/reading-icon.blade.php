{{-- Line glyphs for the readings row, 24 px grid, stroked in currentColor. --}}
@props(['name'])

<svg {{ $attributes->class('hz-reading-icon') }} viewBox="0 0 24 24" aria-hidden="true">
    @switch($name)
        @case('shade')
            <path d="M10 13.6V5a2 2 0 0 1 4 0v8.6a4 4 0 1 1-4 0Z" /><path d="M12 9v6.5" /><path d="M16.5 6.5h2M16.5 9.5h2" />
            @break
        @case('shield')
            <path d="M6.5 5h11M5.5 8h13M5 11h14M5.5 14h13" /><path d="M12 14v7" /><path d="M9.5 21h5" />
            @break
        @case('humidity')
            <path d="M12 3.5s6 6.4 6 10.8a6 6 0 0 1-12 0C6 9.9 12 3.5 12 3.5Z" />
            @break
        @case('dew-point')
            <path d="M12 3.5s4.8 5.1 4.8 8.6a4.8 4.8 0 0 1-9.6 0c0-3.5 4.8-8.6 4.8-8.6Z" /><path d="M4 20.5h16" /><path d="M7 17.5h10" />
            @break
        @case('pressure')
            <circle cx="12" cy="12" r="8.5" /><path d="M12 12l4.2-3.6" /><path d="M7.5 16h9" /><circle cx="12" cy="12" r="0.8" />
            @break
        @case('wind')
            <path d="M5 3v18" /><path d="M5 5.5l14 2v5l-14 2Z" /><path d="M9.7 6.2v7.6M14.3 6.8v6.4" />
            @break
        @case('noise')
            <path d="M4 9.5h3.5L12 5.5v13l-4.5-4H4Z" /><path d="M15.5 9a4.2 4.2 0 0 1 0 6M18.2 6.5a8 8 0 0 1 0 11" />
            @break
        @case('light')
            <circle cx="12" cy="12" r="3.8" /><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6" />
            @break
    @endswitch
</svg>
