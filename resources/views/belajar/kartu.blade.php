@extends('layouts.app')
@section('judul', $kategori.' - Belajar - '.config('app.name'))

@section('isi')
<div class="kepala">
    <div>
        <h1>{{ $kategori }}</h1>
        <p>Ketuk kartu untuk melihat padanan bahasa Banjar.</p>
    </div>
    <a class="tombol dengar" href="{{ route('belajar') }}">← Semua topik</a>
</div>

<div class="belajar-kartu">
    <div class="trek gradasi" style="background:rgba(116,56,74,.8)"><span id="trek" style="width:0%"></span></div>
    <span class="posisi" id="posisi"></span>

    <div class="kartu kartu-balik" id="kartu">
        <span class="alis" id="tag"></span>
        <span class="kata" id="kata"></span>
        <small id="contoh"></small>
    </div>

    <div class="kontrol">
        <button type="button" class="tombol dengar besar" id="sebelumnya">← Sebelumnya</button>
        <button type="button" class="tombol besar" id="hafal">Sudah hafal</button>
        <button type="button" class="tombol dengar besar" id="berikutnya">Berikutnya →</button>
    </div>
</div>
@endsection

@push('skrip')
<script>
    const kartu = @json($kartu);
    const $ = (id) => document.getElementById(id);
    let i = 0, balik = false;

    function tampil() {
        const k = kartu[i];
        $('kartu').classList.toggle('balik', balik);
        $('tag').textContent = balik ? 'Bahasa Banjar' : 'Bahasa Indonesia';
        $('tag').style.color = balik ? 'var(--emas)' : '';
        $('kata').textContent = balik ? k.banjar : k.indonesia;
        $('contoh').textContent = balik && k.contohBanjar ? k.contohBanjar + ' = ' + k.contohIndonesia : '';
        $('posisi').textContent = `Kartu ${i + 1} dari ${kartu.length} · ${kartu.filter((x) => x.hafal).length} dihafal`;
        $('trek').style.width = ((i + 1) / kartu.length) * 100 + '%';
        $('sebelumnya').disabled = i === 0;
        $('berikutnya').disabled = i === kartu.length - 1;
        $('hafal').textContent = k.hafal ? 'Sudah dihafal ✓' : 'Sudah hafal';
    }

    $('kartu').addEventListener('click', () => { balik = !balik; tampil(); });
    $('sebelumnya').addEventListener('click', () => { if (i > 0) { i--; balik = false; tampil(); } });
    $('berikutnya').addEventListener('click', () => { if (i < kartu.length - 1) { i++; balik = false; tampil(); } });

    $('hafal').addEventListener('click', async () => {
        const k = kartu[i];
        if (!k.hafal) {
            k.hafal = true;
            tampil();
            await Ulun.kirim(@js(route('belajar.tandai')), { word_id: k.id });
        }
        if (i < kartu.length - 1) { i++; balik = false; tampil(); }
    });

    tampil();
</script>
@endpush
