@extends('layouts.app')
@section('judul', 'Peringkat - '.config('app.name'))

@section('isi')
@use('App\Services\Liga')
@php
    $info = Liga::PANGKAT[$pangkat];
    $indeks = array_search($pangkat, Liga::URUTAN, true);
    $depan = Liga::berikutnya($pangkat);
    $batas = Liga::bertahan($pangkat);
    $batasDepan = $depan ? Liga::bertahan($depan) : null;

    $hari = intdiv($sisa, 86400);
    $jam = intdiv($sisa % 86400, 3600);
    $menit = intdiv($sisa % 3600, 60);
    $sisaTeks = $hari > 0 ? "{$hari} hari {$jam} jam" : ($jam > 0 ? "{$jam} jam {$menit} menit" : "{$menit} menit");

    $xpSaya = $aku->xp ?? 0;
    $posSaya = $aku->posisi ?? 1;
    $zonaNaik = $depan && $posSaya <= Liga::JUMLAH_NAIK;
    $naikTercapai = $zonaNaik && $xpSaya > 0 && $xpSaya >= $batasDepan;
    $aman = $xpSaya >= $batas;

    $bataNaik = min($papan->count(), Liga::JUMLAH_NAIK);
    $barisTurun = $batas > 0 ? $papan->first(fn ($p) => $p->xp < $batas)?->posisi : null;

    $medali = [1 => ['#f6cf62', '#a8740a'], 2 => ['#d6dce5', '#68707d'], 3 => ['#e3a06a', '#7a3f17']];
@endphp

<div class="kepala">
    <div>
        <h1>Peringkat</h1>
        <p>Bersaing mingguan dengan sesama pelajar Banjar. Kumpulkan XP, naikkan pangkat ligamu.</p>
    </div>
    <x-pil-level :user="$user" />
</div>

<div class="liga-tata">
    {{-- Papan peringkat --}}
    <section class="kartu liga-papan">
        <div class="liga-rak" role="list">
            @foreach (Liga::URUTAN as $i => $kode)
                <div class="liga-sel {{ $i === $indeks ? 'sekarang' : ($i < $indeks ? 'lewat' : 'kunci') }}" role="listitem" title="{{ Liga::PANGKAT[$kode]['nama'] }}">
                    <x-lencana-liga :pangkat="$kode" :terkunci="$i > $indeks" />
                </div>
            @endforeach
        </div>

        <div class="liga-judul">
            <h2>Liga {{ $info['nama'] }}</h2>
            @if ($depan)
                <p>{{ Liga::JUMLAH_NAIK }} teratas dengan minimal <b>{{ $batasDepan }} XP</b> akan naik ke Liga {{ Liga::PANGKAT[$depan]['nama'] }}</p>
            @else
                <p>Puncak liga! Kumpulkan minimal <b>{{ $batas }} XP</b> tiap pekan untuk bertahan.</p>
            @endif
            <span class="liga-waktu">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                Berakhir dalam {{ $sisaTeks }}
            </span>
        </div>

        <ol class="liga-daftar">
            @foreach ($papan as $p)
                @if ($depan && $p->posisi === $bataNaik + 1 && $papan->count() > $bataNaik)
                    <li class="liga-sekat naik"><span>▲ Zona naik · {{ Liga::JUMLAH_NAIK }} teratas</span></li>
                @endif
                @if ($barisTurun && $p->posisi === $barisTurun)
                    <li class="liga-sekat turun"><span>▼ Zona turun · di bawah {{ $batas }} XP</span></li>
                @endif
                <li class="liga-baris {{ $p->saya ? 'saya' : '' }}">
                    <span class="liga-pos">
                        @if (isset($medali[$p->posisi]))
                            <svg viewBox="0 0 28 28" width="30" height="30" aria-label="Peringkat {{ $p->posisi }}">
                                <path d="M9 1h4l2 8h-4zM19 1h-4l-2 8h4z" fill="{{ $medali[$p->posisi][1] }}" opacity=".7"/>
                                <circle cx="14" cy="17" r="9.5" fill="{{ $medali[$p->posisi][1] }}"/>
                                <circle cx="14" cy="17" r="7.6" fill="{{ $medali[$p->posisi][0] }}"/>
                                <text x="14" y="21.4" text-anchor="middle" font-size="12" font-weight="800" fill="{{ $medali[$p->posisi][1] }}">{{ $p->posisi }}</text>
                            </svg>
                        @else
                            {{ $p->posisi }}
                        @endif
                    </span>
                    <span class="avatar warna-{{ $p->id % 6 }}">{{ $p->inisial }}</span>
                    <span class="liga-nama">{{ $p->nama }}@if ($p->saya) <em>Kamu</em>@endif</span>
                    <span class="liga-xp">{{ number_format($p->xp, 0, ',', '.') }} <small>XP</small></span>
                </li>
            @endforeach
        </ol>

        @if ($papan->count() < 2)
            <div class="liga-sepi">
                <b>Kamu masih sendirian di grup ini.</b>
                <span>Ajak teman memakai Ulun Banjar. Pemain aktif akan otomatis masuk grup dan bersaing denganmu.</span>
            </div>
        @endif
    </section>

    {{-- Kolom samping --}}
    <aside class="liga-sisi">
        <div class="kartu liga-kartu">
            <div class="liga-kartu-kepala">
                <h3>Targetmu pekan ini</h3>
                <span class="liga-cip {{ $aman ? 'aman' : 'bahaya' }}">{{ $aman ? 'Aman' : 'Terancam turun' }}</span>
            </div>

            @if ($batas > 0)
                <div class="liga-target">
                    <div><span>Bertahan di liga</span><b>{{ min($xpSaya, $batas) }}/{{ $batas }} XP</b></div>
                    <div class="misi-trek"><span style="width: {{ min(100, $xpSaya / $batas * 100) }}%"></span></div>
                    <small>{{ $aman ? 'Kamu sudah aman dari turun pangkat.' : 'Kurang '.($batas - $xpSaya).' XP lagi supaya tidak turun.' }}</small>
                </div>
            @else
                <p class="liga-catatan">Perunggu adalah liga awal, tidak ada batas turun.</p>
            @endif

            @if ($depan)
                <div class="liga-target">
                    <div><span>Naik ke {{ Liga::PANGKAT[$depan]['nama'] }}</span><b>{{ min($xpSaya, $batasDepan) }}/{{ $batasDepan }} XP</b></div>
                    <div class="misi-trek"><span style="width: {{ min(100, $xpSaya / $batasDepan * 100) }}%"></span></div>
                    <small>
                        Posisimu #{{ $posSaya }}.
                        @if ($naikTercapai) Kamu di jalur naik, pertahankan! @elseif (! $zonaNaik) Butuh masuk {{ Liga::JUMLAH_NAIK }} besar. @else Butuh {{ $batasDepan - $xpSaya }} XP lagi. @endif
                    </small>
                </div>
            @endif
        </div>

        <div class="kartu liga-kartu">
            <h3>Pekan lalu</h3>
            @if ($lalu)
                @php
                    $kata = ['naik' => 'Naik pangkat', 'tetap' => 'Bertahan', 'turun' => 'Turun pangkat'][$lalu->hasil];
                @endphp
                <div class="liga-lalu {{ $lalu->hasil }}">
                    <x-lencana-liga :pangkat="$lalu->pangkat" />
                    <div>
                        <b>{{ $kata }}</b>
                        <span>Liga {{ Liga::PANGKAT[$lalu->pangkat]['nama'] }} · peringkat #{{ $lalu->posisi }} · {{ $lalu->xp_akhir }} XP</span>
                    </div>
                </div>
            @else
                <p class="liga-catatan">Ini pekan pertamamu di liga. Hasilnya muncul setelah pekan berakhir.</p>
            @endif
        </div>
    </aside>
</div>
@endsection