@extends('layouts.app')
@section('judul', 'Profil - '.config('app.name'))

@section('isi')
<div class="kepala">
    <div>
        <h1>Profil saya</h1>
        <p>Informasi pribadi dan akunmu.</p>
    </div>
    <div class="kepala-aksi">
        <a class="tombol emas" href="{{ route('profil.edit') }}">Edit profil</a>
        <form method="POST" action="{{ route('keluar') }}">
            @csrf
            <button type="submit" class="tombol bahaya">Keluar</button>
        </form>
    </div>
</div>

@if (session('status')) <div class="pesan">{{ session('status') }}</div> @endif

<div class="kartu profil-kartu">
    <div class="motif"></div>
    <div class="avatar-besar {{ $user->foto ? 'ada-foto' : '' }}">
        @if ($user->foto)<img src="{{ $user->urlFoto() }}" alt="Foto profil {{ $user->name }}">@else{{ $user->inisial() }}@endif
    </div>
    <div class="profil-info">
        <h2>{{ $user->name }}</h2>
        <div class="chips">
            <span class="chip-info"><b>Lv {{ $user->level() }}</b><span>{{ $user->namaLevel() }}</span></span>
            <span class="chip-info streak">{{ $beruntun }} hari berturut-turut</span>
        </div>
        <div class="xp-baris">
            <b>{{ number_format($user->xp(), 0, ',', '.') }} / {{ number_format($user->xpTarget(), 0, ',', '.') }} XP</b>
            <small>{{ $user->xpSisa() > 0 ? $user->xpSisa().' XP lagi menuju Level '.($user->level() + 1) : 'Level tertinggi tercapai' }}</small>
        </div>
        <div class="trek"><span style="width: {{ $user->xpPersen() }}%"></span></div>
    </div>
</div>

<div class="profil-tengah">
    <div class="kartu">
        <div class="kartu-judul"><h2>Informasi akun</h2><a class="tautan" href="{{ route('profil.edit') }}">Ubah</a></div>
        <div class="info-akun">
            <div class="info-baris"><span class="info-ikon"></span><div><small>Nama lengkap</small><b>{{ $user->name }}</b></div></div>
            <div class="info-baris"><span class="info-ikon"></span><div><small>Email</small><b>{{ $user->email }}</b></div></div>
            <div class="info-baris"><span class="info-ikon"></span><div><small>Nomor telepon</small><b>{{ $user->phone ?: '–' }}</b></div></div>
        </div>
    </div>

    <div class="kolom-profil">
        <div class="statistik tiga">
            <div class="kartu stat"><span>Kata dipelajari</span><b>{{ $ringkas['dipelajari'] }}</b><small>dari {{ $ringkas['totalKata'] }} kata</small></div>
            <div class="kartu stat"><span>Skor kuis</span><b>{{ $ringkas['rataKuis'] }}%</b><small>rata-rata</small></div>
            <div class="kartu stat"><span>Terjemahan</span><b>{{ $ringkas['terjemahan'] }}</b><small>kalimat diterjemahkan</small></div>
        </div>
        <div class="kartu">
            <div class="kartu-judul"><h2>Aktivitas belajar</h2><span class="tautan" style="color:var(--emas-tua)">Streak {{ $beruntun }} hari</span></div>
            <div class="isi-kartu" style="gap:14px">
                <div class="pekan besar">
                    @foreach ($pekan as $h)
                        <div @class(['hari', 'aktif' => $h['aktif'], 'ini' => $h['hariIni']])>
                            <span class="hari-lingkar"></span>{{ $h['penuh'] }}
                        </div>
                    @endforeach
                </div>
                <p class="hero-sub">{{ $beruntun > 0 ? "Kamu belajar {$beruntun} hari berturut-turut. Pertahankan!" : 'Selesaikan 1 pelajaran hari ini untuk memulai streak.' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="kartu">
    <div class="kartu-judul">
        <h2>Lencana motif sasirangan</h2>
        <span class="hero-sub">{{ collect($lencana)->where('terbuka')->count() }} dari {{ count($lencana) }} terbuka</span>
    </div>
    <div class="lencana-daftar">
        @foreach ($lencana as $l)
            <div @class(['lencana', 'terbuka' => $l['terbuka']]) title="{{ $l['syarat'] }}">
                <span class="medali"><x-ikon :nama="$l['ikon'] ?? 'medali'" /></span>
                <b>{{ $l['nama'] }}</b>
                <small>{{ $l['terbuka'] ? 'Terbuka' : 'Terkunci' }}</small>
            </div>
        @endforeach
    </div>
</div>
@endsection
