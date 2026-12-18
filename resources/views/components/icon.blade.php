@props(['name'])

<svg {{ $attributes->class(['icon']) }} aria-hidden="true" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    @switch($name)
        @case('list')
            <path d="m3 6 1.5 1.5L7 5M10 6h10M3 12h3m4 0h10M3 18h3m4 0h10"/>
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('edit')
            <path d="m15 5 4 4M5 15l-1 5 5-1L20 8a2.8 2.8 0 0 0-4-4z"/>
            @break
        @case('delete')
            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5m4-5v5"/>
            @break
        @case('grip')
            <path stroke-width="3" d="M9 6h0m6 0h0M9 12h0m6 0h0M9 18h0m6 0h0"/>
            @break
        @case('check')
            <path d="m5 12 4 4 10-10"/>
            @break
        @case('back')
            <path d="m10 6-6 6 6 6M4 12h16"/>
            @break
    @endswitch
</svg>
