@extends('layouts.app')
@section('judul', 'Kamus - '.config('app.name'))

@php
    $keBanjar = $arah === 'banjar';
    $tanpa = fn (array $buang, array $tambah = []) => route('kamus', array_merge(request()->except(array_merge(['page'], $buang)), $tambah));
@endphp

@section('isi')
<div class="kepala">
    <div>
        <h1>Kamus Banjar</h1>
        <p>Cari arti kata Banjar, lihat contoh kalimat, dan tandai kata yang sudah kamu pelajari.</p>
    </div>
    <div class="sakelar">
        <a href="{{ $tanpa(['arah'], ['arah' => 'banjar']) }}" @class(['aktif' => $keBanjar])>Banjar → Indonesia</a>
        <a href="{{ $tanpa(['arah'], ['arah' => 'indonesia']) }}" @class(['aktif' => ! $keBanjar])>Indonesia → Banjar</a>
    </div>
</div>

<form class="cari" method="GET" action="{{ route('kamus') }}">
    <x-ikon nama="cari" />
    <input type="search" name="q" value="{{ $q }}" data-cari placeholder="Cari kata, misalnya “handak” atau “mau”" autocomplete="off">
    @if ($kategori) <input type="hidden" name="kategori" value="{{ $kategori }}"> @endif
    @if (! $keBanjar) <input type="hidden" name="arah" value="indonesia"> @endif
    <span class="kbd">/</span>
</form>

<div class="saring">
    <a href="{{ $tanpa(['kategori']) }}" @class(['aktif' => $kategori === ''])>Semua <span>{{ $totalKata }}</span></a>
    @foreach ($daftarKategori as $k)
        <a href="{{ $tanpa(['kategori'], ['kategori' => $k->kategori]) }}" @class(['aktif' => $kategori === $k->kategori])>
            {{ $k->kategori }} <span>{{ $k->total }}</span>
        </a>
    @endforeach
</div>

<div class="meta">
    <span>Menampilkan {{ $kata->count() }} dari {{ $kata->total() }} {{ $kategori !== '' ? mb_strtolower($kategori) : 'kata' }}</span>
    <span>Dipelajari <span data-jumlah-hafal>{{ $hafal->count() }}</span> dari {{ $totalKata }} kata</span>
    <div class="meta-bar"><span data-bar-hafal="{{ max($totalKata, 1) }}" style="width: {{ $totalKata > 0 ? round($hafal->count() / $totalKata * 100) : 0 }}%"></span></div>
</div>

<div class="kamus-grid">
    @forelse ($kata as $w)
        @php
            $sudah = $hafal->has($w->id);
            $utama = $keBanjar ? $w->banjar_kuala : $w->indonesia;
            $arti = $keBanjar ? $w->indonesia : $w->banjar_kuala;
            $contoh1 = $keBanjar ? $w->contoh_banjar : $w->contoh_indonesia;
            $contoh2 = $keBanjar ? $w->contoh_indonesia : $w->contoh_banjar;
        @endphp
        <article @class(['kartu', 'kata-kartu', 'hafal' => $sudah]) data-kartu>
            <div class="kata-atas">
                <span class="badge">{{ $w->kategori }}</span>
                <span class="titik-hafal"><x-ikon nama="centang" width="14" height="14" /></span>
            </div>
            <div>
                <div class="kata-utama">{{ $utama }}</div>
                <div class="kata-arti">{{ $arti }}</div>
            </div>
            <div class="sekat"></div>
            <div>
                <div class="contoh-label">CONTOH</div>
                @if ($contoh1)
                    <div class="contoh-1">“{{ $contoh1 }}”</div>
                    <div class="contoh-2">{{ $contoh2 }}</div>
                @else
                    <div class="contoh-2">Belum ada contoh kalimat.</div>
                @endif
            </div>
            <div class="aksi-kartu">
                <button type="button" class="tombol dengar" data-dengarkan="{{ $w->banjar_kuala }}"><x-ikon nama="suara" /> Dengarkan</button>
                <button type="button" @class(['tombol', 'hafal', 'sudah' => $sudah]) data-hafal="{{ $w->id }}" data-label-sudah="Sudah dipelajari">
                    <x-ikon nama="centang" class="i-centang" /><span>{{ $sudah ? 'Sudah dipelajari' : 'Tandai dipelajari' }}</span>
                </button>
            </div>
        </article>
    @empty
        <p class="kartu kosong">Kata tidak ditemukan.</p>
    @endforelse
</div>

@if ($kata->hasPages())
    <div class="halaman">
        @if ($kata->onFirstPage()) <span class="mati">← Sebelumnya</span>
        @else <a href="{{ $kata->previousPageUrl() }}">← Sebelumnya</a> @endif

        <span class="info">Halaman {{ $kata->currentPage() }} dari {{ $kata->lastPage() }}</span>

        @if ($kata->hasMorePages()) <a href="{{ $kata->nextPageUrl() }}">Berikutnya →</a>
        @else <span class="mati">Berikutnya →</span> @endif
    </div>
@endif

<p class="catatan">Tombol “Dengarkan” memutar suara bahasa Indonesia sebagai pelafalan pembanding.</p>
@endsection
