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
    @case('motif-sarigading')
        <svg {{ $attributes }} width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3l8 11-8 11-8-11z"/><path d="M14 8.5l4 5.5-4 5.5-4-5.5z" fill="currentColor" fill-opacity=".28"/><circle cx="14" cy="14" r="1.3" fill="currentColor" stroke="none"/></svg>
        @break
    @case('motif-bayam-raja')
        <svg {{ $attributes }} width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 25V13"/><path d="M14 22c-5 0-8-3-8-7 5 0 8 3 8 7zM14 22c5 0 8-3 8-7-5 0-8 3-8 7z"/><path d="M14 4c-3.2 2.6-3.2 6.4 0 9.6 3.2-3.2 3.2-7 0-9.6z" fill="currentColor" fill-opacity=".28"/></svg>
        @break
    @case('motif-kambang-kacang')
        <svg {{ $attributes }} width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><g fill="currentColor" fill-opacity=".2"><circle cx="14" cy="7.6" r="3.4"/><circle cx="20.2" cy="12" r="3.4"/><circle cx="17.8" cy="19.3" r="3.4"/><circle cx="10.2" cy="19.3" r="3.4"/><circle cx="7.8" cy="12" r="3.4"/></g><circle cx="14" cy="14" r="2.2" fill="currentColor" stroke="none"/></svg>
        @break
    @case('motif-naga-balimbur')
        <svg {{ $attributes }} width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8c0-3 4-4 7-2s4 6 0 8-7 5-3 8c3 2 8 1 10-3"/><circle cx="6" cy="8" r="1.6" fill="currentColor" stroke="none"/><path d="M21 19l2.5 1-1 2.6"/></svg>
        @break
    @case('motif-bintang-bahambur')
        <svg {{ $attributes }} width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4l2.3 7.7L24 14l-7.7 2.3L14 24l-2.3-7.7L4 14l7.7-2.3z" fill="currentColor" fill-opacity=".28"/><circle cx="23" cy="5" r="1.2" fill="currentColor" stroke="none"/><circle cx="5" cy="23" r="1.2" fill="currentColor" stroke="none"/><circle cx="5" cy="5" r=".9" fill="currentColor" stroke="none"/><circle cx="23" cy="23" r=".9" fill="currentColor" stroke="none"/></svg>
        @break
    @case('motif-hiris-gagatas')
        <svg {{ $attributes }} width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9l5-3.5 5 3.5 5-3.5 5 3.5M4 15.5l5-3.5 5 3.5 5-3.5 5 3.5M4 22l5-3.5 5 3.5 5-3.5 5 3.5"/></svg>
        @break
@endswitch
