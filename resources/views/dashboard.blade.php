@extends('layouts.app')
@section('judul', 'Belajar - '.config('app.name'))

@php
    $geser = [0, 45, 64, 45, 0, -45, -64, -45, 0, 45]; // zig-zag jalur (px)
    $maskotBagian = [
        'memperkenalkan-diri'       => ['kiri' => 'halo',   'kanan' => 'idle'],
        'bergaul-dengan-orang-lain' => ['kiri' => 'ketawa', 'kanan' => 'joget'],
        'kuliner'                   => ['kiri' => 'benar',  'kanan' => 'berpikir'],
        'piknik'                    => ['kiri' => 'tidur',  'kanan' => 'salah'],
        'menjelajahi-bandara'       => ['kanan' => 'selesai'],
    ];
@endphp

@section('isi')
<div class="kepala">
    <div>
        <h1>Salamat datang, {{ $user->namaDepan() }}!</h1>
        <p>Selesaikan level satu per satu. Lulus dengan minimal {{ $nilaiLulus }} jawaban benar dari 10 soal.</p>
    </div>
    <x-pil-level :user="$user" />
</div>

<div class="jalur-tata">
    {{-- Jalur belajar --}}
    <div class="kartu jalur">
        @foreach ($peta as $bagian)
            <section class="bagian">
                <div class="bagian-judul">
                    <h2>{{ $bagian['judul'] }}</h2>
                    <small>{{ $bagian['selesai'] }}/{{ count($bagian['level']) }}</small>
                </div>

                <div class="level-daftar">
                    @foreach ($maskotBagian[$bagian['slug']] ?? [] as $posisi => $gif)
                        <img class="maskot maskot-{{ $posisi }}" src="{{ asset('images/maskot/bekantan_'.$gif.'.gif') }}" alt="" aria-hidden="true" loading="lazy" decoding="async" draggable="false">
                    @endforeach

                    @foreach ($bagian['level'] as $lv)
                        @php
                            $gaya = '--geser: '.$geser[($lv['no'] - 1) % count($geser)].'px';
                            $tujuan = route('level', ['bagian' => $bagian['slug'], 'level' => $lv['no']]);
                            $kelas = 'level '.$lv['status'].($lv['sekarang'] ? ' sekarang' : '');
                        @endphp

                        @if ($lv['status'] === 'kunci')
                            <span class="{{ $kelas }}" style="{{ $gaya }}" aria-disabled="true" title="Selesaikan level sebelumnya dulu">
                                <b>{{ $lv['no'] }}</b>
                            </span>
                        @else
                            <a href="{{ $tujuan }}" class="{{ $kelas }}" style="{{ $gaya }}"
                               aria-label="{{ $bagian['judul'] }}, level {{ $lv['no'] }}{{ $lv['status'] === 'selesai' ? ', tuntas' : '' }}"
                               @if ($lv['skor'] !== null) title="Skor terbaik {{ $lv['skor'] }}/10" @endif>
                                @if ($lv['sekarang'])<i class="gelembung">MULAI</i>@endif
                                @if ($lv['status'] === 'selesai')
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8.5l3.2 3L13 4.5"/></svg>
                                @else
                                    <b>{{ $lv['no'] }}</b>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>

    {{-- Kolom kanan --}}
    <aside class="jalur-samping">
        @php
            $aktifPekan = $pekan->where('aktif', true)->count();
            $isiBar = max(8, (int) round($aktifPekan / 7 * 100));
            $sudahHariIni = (bool) ($pekan->last()['aktif'] ?? false);
            $gelar = match (true) {
                $beruntun >= 30 => 'ANAK BANUA',
                $beruntun >= 7 => 'RAJIN BANAR',
                $beruntun >= 3 => 'MAKIN RAJIN',
                $beruntun >= 1 => 'BARU MEMULAI',
                default => 'AYO MULAI',
            };
        @endphp
        <div class="streak-kartu">
            <div class="streak-kepala">
                <div>
                    <span class="streak-lencana">{{ $gelar }}</span>
                    <h2>{{ $beruntun }} hari beruntun</h2>
                    <p>{{ $sudahHariIni ? 'Kamu sudah belajar hari ini. Mantap!' : 'Belajar hari ini agar streak-mu tidak putus!' }}</p>
                </div>
                <x-gim nama="api" class="streak-api-besar {{ $beruntun === 0 ? 'mati' : '' }}" />
            </div>
            <div class="streak-papan">
                <div class="streak-hari">
                    @foreach ($pekan as $h)
                        <span @class(['ini' => $h['hariIni']])>{{ mb_substr($h['singkat'], 0, 1) }}</span>
                    @endforeach
                </div>
                <div class="streak-bar">
                    <span style="width: {{ $isiBar }}%"></span>
                    <x-gim nama="api" style="left: calc({{ $isiBar }}% - 14px)" />
                </div>
            </div>
        </div>

        <div class="kartu">
            <div class="kartu-judul">
                <h2>Misi Harian</h2>
                <a class="tautan-besar" href="{{ route('misi') }}">LIHAT SEMUA</a>
            </div>
            @include('partials.misi-daftar', ['misi' => $misi, 'rinci' => false])
        </div>
    </aside>
</div>
@endsection

@push('skrip')
<script src="{{ asset('js/misi.js') }}"></script>
@endpush