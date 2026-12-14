@extends('layouts.app')
@section('judul', 'Misi - '.config('app.name'))

@section('isi')
<div class="kepala">
    <div>
        <h1>Misi Harian</h1>
        <p>Selesaikan misi, lalu buka peti untuk mendapatkan koin. Misi diperbarui setiap hari.</p>
    </div>
    <x-pil-level :user="$user" />
</div>

<div class="kartu misi-halaman">
    <div class="kartu-judul">
        <h2>Misi hari ini</h2>
        <span class="misi-ringkas">{{ $diambil }}/{{ count($misi) }} hadiah diambil</span>
    </div>
    @include('partials.misi-daftar', ['misi' => $misi, 'rinci' => true])
</div>
@endsection

@push('skrip')
<script src="{{ asset('js/misi.js') }}"></script>
@endpush