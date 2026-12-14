@extends('layouts.tamu')
@section('judul', 'Daftar - '.config('app.name'))

@section('isi')
<div class="tab">
    <a href="{{ route('login') }}">Masuk</a>
    <a href="{{ route('daftar') }}" class="aktif">Daftar</a>
</div>

<div class="judul-kartu">
    <h1>Buat akun baru</h1>
    <p>Daftar untuk mulai belajar bahasa Banjar.</p>
</div>

<form method="POST" action="{{ route('daftar.simpan') }}" style="display:flex;flex-direction:column;gap:16px">
    @csrf
    <div class="medan">
        <div class="medan-label"><label for="name">Nama lengkap</label></div>
        <div class="isian"><input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus></div>
        @error('name') <span class="galat">{{ $message }}</span> @enderror
    </div>
    <div class="medan">
        <div class="medan-label"><label for="email">Email</label></div>
        <div class="isian"><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required></div>
        @error('email') <span class="galat">{{ $message }}</span> @enderror
    </div>
    <div class="medan">
        <div class="medan-label"><label for="password">Kata sandi</label></div>
        <div class="isian"><input id="password" name="password" type="password" placeholder="Minimal 8 karakter" required></div>
        @error('password') <span class="galat">{{ $message }}</span> @enderror
    </div>
    <div class="medan">
        <div class="medan-label"><label for="password_confirmation">Ulangi kata sandi</label></div>
        <div class="isian"><input id="password_confirmation" name="password_confirmation" type="password" required></div>
    </div>
    <button class="tombol besar penuh" type="submit">Daftar <span>→</span></button>
</form>

<p class="bawah-kartu">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
