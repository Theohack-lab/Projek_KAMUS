{{-- Daftar misi. Variabel: $misi, $rinci (true = tampilkan hadiah koin) --}}
<div class="misi-daftar">
    @foreach ($misi as $m)
        <div class="misi-baris">
            <span class="misi-ikon"><x-gim :nama="$m['ikon']" /></span>
            <div class="misi-isi">
                <b>{{ $m['judul'] }}</b>
                <div class="misi-trek" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $m['target'] }}" aria-valuenow="{{ $m['nilai'] }}">
                    <span style="width: {{ $m['persen'] }}%"></span>
                    <em>{{ $m['nilai'] }} / {{ $m['target'] }}</em>
                </div>
                @if ($rinci)
                    <small class="misi-hadiah"><x-gim nama="koin" class="koin-kecil" /> Hadiah {{ $m['koin'] }} koin</small>
                @endif
            </div>
            <button type="button" class="peti-tombol peti-{{ $m['status'] }}"
                    @if ($m['status'] === 'siap') data-klaim="{{ route('misi.klaim', $m['kode']) }}" data-koin="{{ $m['koin'] }}" @else disabled @endif
                    title="{{ ['kunci' => 'Selesaikan misi untuk membuka peti', 'siap' => 'Ambil hadiahmu!', 'diklaim' => 'Hadiah sudah diambil'][$m['status']] }}">
                <x-gim nama="peti" />
            </button>
        </div>
    @endforeach
</div>

<template id="tpl-hadiah">
    <div class="hadiah-latar" role="dialog" aria-modal="true" aria-label="Hadiah misi">
        <div class="hadiah">
            <span class="alis">Hadiah misi</span>
            <x-gim nama="tumpukan" class="hadiah-gambar" />
            <h2>+<span data-jumlah></span> koin</h2>
            <p>Peti berhasil dibuka. Koin sudah masuk ke dompetmu.</p>
            <button type="button" class="tombol besar" data-tutup>Ambil</button>
        </div>
    </div>
</template>