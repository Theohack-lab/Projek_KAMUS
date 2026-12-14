@props(['nama'])
@switch($nama)
    @case('suara')
        <svg {{ $attributes }} width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M2 6v4h3l4 3V3L5 6H2zm9.5-1.5a4 4 0 0 1 0 7l-.7-.9a2.9 2.9 0 0 0 0-5.2l.7-.9z"/></svg>
        @break
    @case('centang')
        <svg {{ $attributes }} width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5l3.2 3L13 4.5"/></svg>
        @break
    @case('silang')
        <svg {{ $attributes }} width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 4l8 8M12 4l-8 8"/></svg>
        @break
    @case('cari')
        <svg {{ $attributes }} width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="9" cy="9" r="5.5"/><path d="M13.5 13.5L17 17"/></svg>
        @break
    @case('medali')
        <svg {{ $attributes }} width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="14" cy="14" r="10"/><path d="M7 15q3.5-5 7 0t7 0"/></svg>
        @break
@endswitch
