<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/ulun.css') }}">
</head>
<body class="masuk-latar">
    <main class="masuk">
        <section class="masuk-kiri">
            <div class="masuk-merek">
                <img class="logo" src="{{ asset('images/logo.png') }}" alt="Logo {{ config('app.name') }}" style="background: none; object-fit: cover;">
                <div><b>{{ config('app.name') }}</b><small>Kamus &amp; belajar bahasa Banjar</small></div>
            </div>
            <h2 class="judul-besar">Belajar bahasa Banjar, <span>satu kata</span> setiap hari.</h2>
            <p>Kamus, terjemahan, dan kuis interaktif yang dibalut motif sasirangan khas Banjar.</p>
            <div class="fitur"><span>Kamus &amp; terjemah</span><span>Kuis interaktif</span><span>Streak harian</span></div>
            <div class="pratinjau">
                <div class="kartu">
                    <span class="alis">Kata hari ini</span>
                    <span class="kata">Handak</span>
                    <span class="arti-kecil">Mau / ingin</span>
                </div>
                <div class="kartu">
                    <div class="angka"><b>7</b><span>hari berturut-turut</span></div>
                    <div class="titik-hari"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                </div>
            </div>
        </section>

        <section class="kartu kartu-masuk">
            @yield('isi')
        </section>
    </main>
    @stack('skrip')
</body>
</html>
