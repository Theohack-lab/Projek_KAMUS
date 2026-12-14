@extends('layouts.app')
@section('judul', 'Edit Profil - '.config('app.name'))

@section('isi')
<div class="kepala">
    <div>
        <h1>Edit profil</h1>
        <p>Perbarui nama dan nomor telepon kamu.</p>
    </div>
</div>

<form class="kartu kartu-form" method="POST" action="{{ route('profil.update') }}">
    @csrf
    @method('PUT')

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
