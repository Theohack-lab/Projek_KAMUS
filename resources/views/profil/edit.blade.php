@extends('layouts.app')
@section('judul', 'Edit Profil - '.config('app.name'))

@section('isi')
<div class="kepala">
    <div>
        <h1>Edit profil</h1>
        <p>Perbarui nama dan nomor telepon kamu.</p>
    </div>
</div>

<form class="kartu kartu-form" method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="medan">
        <div class="medan-label"><span>Foto profil</span></div>
        <div class="foto-unggah">
            <div class="avatar-besar foto-pratinjau {{ $user->foto ? 'ada-foto' : '' }}" id="fotoPratinjau">
                @if ($user->foto)<img src="{{ $user->urlFoto() }}" alt="">@else<span>{{ $user->inisial() }}</span>@endif
            </div>
            <div class="foto-aksi">
                <label class="tombol garis kecil" for="foto">Pilih foto</label>
                <input id="foto" name="foto" type="file" accept="image/png,image/jpeg,image/webp" hidden>
                @if ($user->foto)
                    <label class="foto-hapus"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto</label>
                @endif
                <small>JPG, PNG, atau WebP. Maksimal 2 MB.</small>
            </div>
        </div>
        @error('foto') <span class="galat">{{ $message }}</span> @enderror
    </div>

    <div class="medan">
        <div class="medan-label"><label for="name">Nama lengkap</label></div>
        <div class="isian"><input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required></div>
        @error('name') <span class="galat">{{ $message }}</span> @enderror
    </div>
    <div class="medan">
        <div class="medan-label"><label for="email">Email</label></div>
        <div class="isian"><input id="email" type="email" value="{{ $user->email }}" disabled></div>
    </div>
    <div class="medan">
        <div class="medan-label"><label for="phone">Nomor telepon</label></div>
        <div class="isian"><input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}"></div>
        @error('phone') <span class="galat">{{ $message }}</span> @enderror
    </div>

    <div class="aksi">
        <button class="tombol" type="submit">Simpan</button>
        <a class="tombol garis" href="{{ route('profil') }}">Batal</a>
    </div>
</form>
@endsection

@push('skrip')
<script>
document.getElementById('foto').addEventListener('change', function () {
    const berkas = this.files[0];
    if (!berkas) return;
    if (berkas.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB.');
        this.value = '';
        return;
    }
    const kotak = document.getElementById('fotoPratinjau');
    kotak.classList.add('ada-foto');
    kotak.innerHTML = '';
    const gambar = new Image();
    gambar.alt = '';
    gambar.src = URL.createObjectURL(berkas);
    kotak.appendChild(gambar);
    const hapus = document.querySelector('input[name="hapus_foto"]');
    if (hapus) hapus.checked = false;
});
</script>
@endpush