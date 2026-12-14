{{-- Kartu "Kata hari ini". Variabel: $kataHariIni, $hariIniHafal, $ringkas (opsional) --}}
<div @class(['kartu', 'kata-hari', 'ringkas' => ($ringkas ?? false), 'lega' => ! ($ringkas ?? false)])>
    <div class="motif"></div>
    @if ($kataHariIni)
        <div class="isi-kartu">
            <div class="jenis-baris">
                <span class="alis">Kata hari ini</span>
                <span class="jenis">{{ mb_strtolower($kataHariIni->kategori) }}</span>
            </div>
            <div class="kata-besar">{{ ucfirst($kataHariIni->banjar_kuala) }}</div>
            <div class="arti"><b>{{ ucfirst($kataHariIni->indonesia) }}</b></div>
            @if ($kataHariIni->contoh_banjar)
                <div class="contoh">
                    <b>{{ $kataHariIni->contoh_banjar }}</b>
                    <small>{{ $kataHariIni->contoh_indonesia }}</small>
                </div>
            @endif
            <div class="aksi">
                <button type="button" class="tombol" data-dengarkan="{{ $kataHariIni->banjar_kuala }}">Dengarkan</button>
                <button type="button" @class(['tombol', 'samar', 'sudah' => $hariIniHafal])
                        data-hafal="{{ $kataHariIni->id }}" data-label-sudah="Sudah dihafal">
                    <span>{{ $hariIniHafal ? 'Sudah dihafal' : 'Simpan ke hafalan' }}</span>
                </button>
            </div>
        </div>
    @else
        <p class="kosong">Belum ada kata. Jalankan <code>php artisan db:seed</code>.</p>
    @endif
</div>
