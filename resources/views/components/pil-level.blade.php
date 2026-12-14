@props(['user'])
@php
    $beruntun = $user->hariBeruntun();
    $toko = \App\Services\Toko::status($user);
@endphp
<div class="kepala-aksi" data-kopi-awal data-kopi="{{ $toko['kopi'] }}" data-maks="{{ $toko['maks'] }}"
     data-detik="{{ $toko['detik'] ?? '' }}" data-ramuan="{{ $toko['ramuan'] }}" data-ramuan-sisa="{{ $toko['ramuan_sisa'] }}">
    <div class="pil-ramuan" data-ramuan-pil @if ($toko['ramuan_sisa'] <= 0) hidden @endif title="Ramuan Dobel XP sedang aktif">
        <x-gim nama="ramuan" /><b>XP ×2</b><small data-ramuan-hitung></small>
    </div>
    <a class="pil-stat kopi" href="{{ route('toko') }}" title="Kopi energi belajar. Isi ulang otomatis 1 kopi tiap 10 menit.">
        <x-gim nama="kopi" /><b data-kopi-teks>{{ $toko['kopi'] }}/{{ $toko['maks'] }}</b><small data-kopi-hitung></small>
    </a>
    <div class="pil-stat api {{ $beruntun === 0 ? 'mati' : '' }}" title="Hari beruntun">
        <x-gim nama="api" /><b>{{ $beruntun }}</b>
    </div>
    <a class="pil-stat koin" href="{{ route('toko') }}" title="Koin. Tukarkan di toko.">
        <x-gim nama="koin" /><b data-saldo-koin>{{ number_format($user->koin(), 0, ',', '.') }}</b>
    </a>
    <div class="pil-level">
        <b>Lv {{ $user->level() }}</b>
        <span>{{ $user->namaLevel() }}</span>
        <small>{{ number_format($user->xp(), 0, ',', '.') }} XP</small>
    </div>
</div>

@once
<script>
    // Kopi & ramuan: hitung mundur langsung di layar (angka asli tetap dihitung server)
    window.Kopi = (() => {
        const awal = document.querySelector('[data-kopi-awal]');
        const st = {
            kopi: +awal.dataset.kopi, maks: +awal.dataset.maks,
            detik: awal.dataset.detik === '' ? null : +awal.dataset.detik,
            ramuan: +awal.dataset.ramuan, ramuan_sisa: +awal.dataset.ramuanSisa,
        };
        const waktu = (s) => String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
        const isi = (sel, fn) => document.querySelectorAll(sel).forEach(fn);

        function gambar() {
            isi('[data-kopi-teks]', (e) => (e.textContent = st.kopi + '/' + st.maks));
            isi('[data-kopi-hitung]', (e) => (e.textContent = st.detik === null ? '' : waktu(st.detik)));
            isi('[data-kopi-bar]', (e) => (e.style.width = (st.kopi / st.maks) * 100 + '%'));
            isi('[data-ramuan-jumlah]', (e) => (e.textContent = st.ramuan));
            isi('[data-ramuan-hitung]', (e) => (e.textContent = st.ramuan_sisa > 0 ? waktu(st.ramuan_sisa) : ''));
            isi('[data-ramuan-pil]', (e) => (e.hidden = st.ramuan_sisa <= 0));
            document.dispatchEvent(new CustomEvent('kopi:berubah'));
        }

        setInterval(() => {
            if (st.detik !== null && --st.detik <= 0) {
                st.kopi = Math.min(st.maks, st.kopi + 1);
                st.detik = st.kopi >= st.maks ? null : 600;
            }
            if (st.ramuan_sisa > 0) st.ramuan_sisa--;
            gambar();
        }, 1000);

        gambar();
        document.addEventListener('DOMContentLoaded', gambar); // isi elemen di bawah komponen ini
        return { ambil: () => st, set: (baru) => { Object.assign(st, baru); gambar(); } };
    })();
</script>
@endonce