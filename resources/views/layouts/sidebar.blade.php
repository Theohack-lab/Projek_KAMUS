@php
    $ikonMenu = [
        'rumah' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="6.5" y="15" width="19" height="13" rx="2" fill="#edb458"/><path d="M2.5 15.5 16 3.5l13.5 12-2.5 2.5L16 8.5 5 18z" fill="#9e1b3f"/><rect x="13" y="19" width="6" height="9" rx="3" fill="#2a0a12"/></svg>',
        'kamus' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="5" y="4" width="22" height="24" rx="3" fill="#9e1b3f"/><rect x="8" y="7" width="16" height="17" rx="2" fill="#fbf3e6"/><path d="M11 12h10M11 16h10M11 20h6" stroke="#edb458" stroke-width="2.2" stroke-linecap="round"/><rect x="5" y="25" width="22" height="3" rx="1.5" fill="#6d1129"/></svg>',
        'terjemah' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="2" y="4" width="18" height="14" rx="4" fill="#e8879c"/><path d="M6 17v6l6-6z" fill="#e8879c"/><rect x="12" y="13" width="18" height="14" rx="4" fill="#edb458"/><path d="M26 26v4.5l-6-4.5z" fill="#edb458"/><path d="M6.5 11h8M11.5 8l3 3-3 3" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M26 20h-8M21 17l-3 3 3 3" fill="none" stroke="#2a0a12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'kartu' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="7" y="5" width="18" height="22" rx="3" fill="#e8879c" transform="rotate(-12 16 16)"/><rect x="7" y="5" width="18" height="22" rx="3" fill="#edb458" transform="rotate(8 16 16)"/><path d="M12 14h8M12 19h5" stroke="#2a0a12" stroke-width="2.2" stroke-linecap="round" transform="rotate(8 16 16)"/></svg>',
        'peringkat' => '<svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3 5 7v8c0 7 5 11 11 14 6-3 11-7 11-14V7z" fill="#edb458"/><path d="M16 3 5 7v8c0 7 5 11 11 14z" fill="#f6cd85"/><path d="M16 10.5l1.9 3.9 4.3.6-3.1 3 .7 4.3-3.8-2.1-3.8 2.1.7-4.3-3.1-3 4.3-.6z" fill="#9e1b3f"/></svg>',
        'misi' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="4" y="14" width="24" height="14" rx="3" fill="#9e1b3f"/><path d="M4 17v-3a9 9 0 0 1 9-9h6a9 9 0 0 1 9 9v3z" fill="#edb458"/><rect x="4" y="15" width="24" height="3" fill="#6d1129"/><rect x="13" y="14" width="6" height="8" rx="2" fill="#edb458"/><circle cx="16" cy="18.5" r="1.3" fill="#2a0a12"/></svg>',
        'toko' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="5" y="13" width="22" height="15" rx="2" fill="#edb458"/><rect x="13" y="18" width="6" height="10" rx="1" fill="#2a0a12"/><rect x="7" y="17" width="4.5" height="5" rx="1" fill="#fbf3e6"/><rect x="20.5" y="17" width="4.5" height="5" rx="1" fill="#fbf3e6"/><path d="M4 5h24l2.5 8.5H1.5z" fill="#9e1b3f"/><path d="M10 5 8.5 13.5M16 5v8.5M22 5l1.5 8.5" stroke="#fbf3e6" stroke-width="2.2"/></svg>',
        'lainnya' => '<svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="13" fill="#e8879c"/><circle cx="10" cy="16" r="2" fill="#fbf3e6"/><circle cx="16" cy="16" r="2" fill="#fbf3e6"/><circle cx="22" cy="16" r="2" fill="#fbf3e6"/></svg>',
    ];

    $menuSidebar = [
        ['rumah', 'Belajar', 'dashboard', ['dashboard', 'level']],
        ['kamus', 'Kamus', 'kamus', 'kamus'],
        ['terjemah', 'Terjemah', 'terjemah', 'terjemah'],
        ['kartu', 'Belajar', 'belajar', 'belajar*'],
        ['peringkat', 'Peringkat', 'peringkat', 'peringkat'],
        ['misi', 'Misi', 'misi', 'misi'],
        ['toko', 'Toko', 'toko', 'toko'],
        ['lainnya', 'Lainnya', null, null],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Ulun Banjar')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/ulun-sidebar.css') }}">
</head>
<body class="ub @yield('kelas-body')" style="--ub-sasirangan: url('{{ asset($latar) }}')">
    <div class="ub-shell">
        <aside class="ub-sidebar">
            <a class="ub-brand" href="{{ route('dashboard') }}">
                <span class="ub-logo">UB</span>
                <span class="ub-brand-teks">
                    <b>Ulun Banjar</b>
                    <small>Belajar bahasa Banjar</small>
                </span>
            </a>

            <p class="ub-label-menu">MENU</p>
            <nav class="ub-nav">
                @foreach ($menuSidebar as [$kunci, $nama, $rute, $pola])
                    @if ($rute)
                        <a href="{{ route($rute) }}" class="ub-nav-item {{ request()->routeIs($pola) ? 'aktif' : '' }}">
                            <span class="ub-nav-ikon">{!! $ikonMenu[$kunci] !!}</span>
                            <span class="ub-nav-nama">{{ $nama }}</span>
                        </a>
                    @else
                        {{-- Halaman belum tersedia --}}
                        <span class="ub-nav-item mati" title="Segera hadir">
                            <span class="ub-nav-ikon">{!! $ikonMenu[$kunci] !!}</span>
                            <span class="ub-nav-nama">{{ $nama }}</span>
                        </span>
                    @endif
                @endforeach
            </nav>

            <figure class="ub-gambar">
                <img src="{{ asset($gambarSidebar) }}" alt="Pasar terapung">
                <figcaption>
                    <b>Waja sampai kaputing</b>
                    <small>Teguh sampai akhir</small>
                </figcaption>
            </figure>

            <a class="ub-pengguna" href="{{ route('profil') }}" title="Profil">
                <span class="ub-avatar">{{ $pengguna->inisial() }}</span>
                <span class="ub-pengguna-teks">
                    <b>{{ $pengguna->name }}</b>
                    <small>Lv {{ $pengguna->level($xpPengguna) }} · {{ $pengguna->namaLevel($xpPengguna) }}</small>
                </span>
            </a>
        </aside>

        <main class="ub-main">
            @yield('isi')
        </main>
    </div>

    <script>
        // Dipakai oleh tombol "Dengarkan" di dashboard dan kamus
        function dengarkan(teks) {
            if (!('speechSynthesis' in window)) return alert('Peramban tidak mendukung suara.');
            const u = new SpeechSynthesisUtterance(teks);
            u.lang = 'id-ID';
            speechSynthesis.cancel();
            speechSynthesis.speak(u);
        }
    </script>
    @stack('skrip')
</body>
</html>
