@extends('layouts.app')
@section('judul', 'Belajar - '.config('app.name'))

@section('isi')
<div class="kepala">
    <div>
        <h1>Belajar per topik</h1>
        <p>Pilih topik, lalu pelajari kosakata lewat kartu belajar.</p>
    </div>
</div>

<div class="topik-grid">
    @foreach ($topik as $t)
        @php
            $sudah = $hafal[$t->kategori] ?? 0;
            $persen = $t->total > 0 ? round($sudah / $t->total * 100) : 0;
        @endphp
        <a class="kartu topik" href="{{ route('belajar.kartu', $t->kategori) }}">
            <b>{{ $t->kategori }}</b>
            <div class="trek"><span style="width: {{ $persen }}%"></span></div>
            <small>{{ $sudah }} / {{ $t->total }} kata dihafal</small>
        </a>
    @endforeach
</div>
@endsection
