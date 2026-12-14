@extends('layouts.app')
@section('judul', 'Toko - '.config('app.name'))

@section('isi')
<div class="kepala">
    <div>
        <h1>Toko</h1>
        <p>Tukarkan koinmu dengan kopi, ramuan, dan peti untuk menunjang belajar.</p>
    </div>
    <x-pil-level :user="$user" />
</div>

@if (session('galat'))
    <div class="pesan bahaya">{{ session('galat') }}</div>
@endif

<div data-toko data-saldo="{{ $saldo }}" data-url-beli="{{ route('toko.beli') }}" data-url-ramuan="{{ route('toko.ramuan') }}" style="display:contents">

    {{-- Tas saya --}}
    <div class="kartu toko-tas">
        <div class="tas-blok">
            <x-gim nama="kopi" class="tas-ikon" />
            <div class="tas-isi">
                <span class="alis">Kopi energi</span>
                <div class="tas-angka"><b data-kopi-teks>{{ $status['kopi'] }}/{{ $status['maks'] }}</b></div>
                <div class="misi-trek"><span data-kopi-bar style="width: {{ $status['kopi'] / $status['maks'] * 100 }}%"></span></div>
                <small>Tiap percobaan level memakai 1 kopi. Isi ulang otomatis 1 kopi tiap 10 menit
                    <span class="tas-hitung" data-kopi-info>· berikutnya dalam <b data-kopi-hitung></b></span>.</small>
            </div>
        </div>

        <div class="tas-sekat"></div>

        <div class="tas-blok">
            <x-gim nama="ramuan" class="tas-ikon" />
            <div class="tas-isi">
                <span class="alis">Ramuan Dobel XP</span>
                <div class="tas-angka"><b data-ramuan-jumlah>{{ $status['ramuan'] }}</b><em>di tas</em></div>
                <small data-ramuan-status>XP ×2 selama 5 menit setelah dipakai.</small>
                <button type="button" class="tombol kecil" data-pakai-ramuan><span>Pakai ramuan</span></button>
            </div>
        </div>
    </div>

    {{-- Tab --}}
    <div class="toko-tab" role="tablist">
        <button type="button" class="aktif" data-tab="semua">Semua</button>
        <button type="button" data-tab="energi">Energi</button>
        <button type="button" data-tab="ramuan">Ramuan</button>
        <button type="button" data-tab="peti">Peti</button>
    </div>

    {{-- Produk --}}
    <div class="toko-grid">
        @foreach ($katalog as $kunci => $it)
            @php
                $besar = match ($it['tipe']) {
                    'kopi' => '+'.$it['jumlah'],
                    'kopi_penuh' => 'Penuh',
                    'ramuan' => '×'.$it['jumlah'],
                    'peti' => '?',
                };
            @endphp
            <article @class(['produk', 'istimewa' => $it['tipe'] === 'peti']) data-kategori="{{ $it['kategori'] }}">
                <div class="produk-visual">
                    @isset($it['label'])<i class="produk-label">{{ $it['label'] }}</i>@endisset
                    <x-gim :nama="$it['ikon']" class="produk-ikon" />
                    <span class="produk-besar">{{ $besar }}</span>
                </div>
                <div class="produk-isi">
                    <b>{{ $it['nama'] }}</b>
                    <small>{{ $it['deskripsi'] }}</small>
                    <div class="produk-harga"><x-gim nama="koin" /> {{ number_format($it['harga'], 0, ',', '.') }}</div>
                    <button type="button" class="tombol penuh" data-beli="{{ $kunci }}" data-harga="{{ $it['harga'] }}" data-tipe="{{ $it['tipe'] }}"><span>Beli</span></button>
                </div>
            </article>
        @endforeach
    </div>

    {{-- Gudang ikon untuk jendela hadiah peti (disalin oleh JS) --}}
    <div hidden data-gudang>
        <span data-ikon="koin"><x-gim nama="tumpukan" class="hadiah-gambar" /></span>
        <span data-ikon="kopi"><x-gim nama="kopi" class="hadiah-gambar kecil" /></span>
        <span data-ikon="ramuan"><x-gim nama="ramuan" class="hadiah-gambar kecil" /></span>
    </div>
</div>

<div class="toast" data-toast hidden></div>
@endsection

@push('skrip')
<script src="{{ asset('js/toko.js') }}"></script>
@endpush