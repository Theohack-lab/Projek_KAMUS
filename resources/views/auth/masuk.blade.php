@extends('layouts.tamu')
@section('judul', 'Masuk - '.config('app.name'))

@section('isi')
<div class="tab">
    <a href="{{ route('login') }}" class="aktif">Masuk</a>
    <a href="{{ route('daftar') }}">Daftar</a>
</div>

<div class="judul-kartu">
    <h1>Salamat datang kembali</h1>
    <p>Masuk untuk melanjutkan streak belajarmu.</p>
</div>

<form method="POST" action="{{ route('masuk') }}" style="display:flex;flex-direction:column;gap:20px">
    @csrf
    <div class="medan">
        <div class="medan-label"><label for="email">Email</label></div>
        <div class="isian"><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus></div>
        @error('email') <span class="galat">{{ $message }}</span> @enderror
    </div>

    <div class="medan">
        <div class="medan-label"><label for="password">Kata sandi</label><a href="#" onclick="return false">Lupa kata sandi?</a></div>
        <div class="isian">
            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" required>
            <button type="button" id="tampil">Tampil</button>
        </div>
        @error('password') <span class="galat">{{ $message }}</span> @enderror
    </div>

    <label class="ingat"><input type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini</label>

    <button class="tombol besar penuh" type="submit">Masuk <span>→</span></button>
</form>

<div class="pemisah">atau</div>
<div class="tombol-google" aria-disabled="true" title="Segera hadir"><i>G</i> Masuk dengan Google</div>

<p class="bawah-kartu">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sekarang</a></p>
<p class="syarat">Dengan masuk ke {{ config('app.name') }}, kamu menyetujui Ketentuan dan Kebijakan Privasi kami.</p>
@endsection

@push('skrip')
<script>
    const sandi = document.getElementById('password');
    const tombol = document.getElementById('tampil');
    tombol.addEventListener('click', () => {
        const buka = sandi.type === 'password';
        sandi.type = buka ? 'text' : 'password';
        tombol.textContent = buka ? 'Sembunyi' : 'Tampil';
    });
</script>
@endpush
