<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/** Misi harian: kemajuan dihitung dari aktivitas hari ini. Ubah daftar di bawah sesuka hati. */
class Misi
{
    /** kode => [judul, target, hadiah koin, ikon] */
    public const DAFTAR = [
        'xp' => ['Dapatkan 50 XP', 50, 20, 'xp'],
        'level' => ['Kerjakan 2 kuis level', 2, 30, 'level'],
        'hafal' => ['Hafalkan 5 kata baru', 5, 25, 'hafal'],
        'sempurna' => ['Raih skor sempurna 10/10', 1, 40, 'sempurna'],
        'terjemah' => ['Terjemahkan 3 kalimat', 3, 15, 'terjemah'],
    ];

    /** @return array<int, array<string, mixed>> status: kunci | siap | diklaim */
    public static function daftar(User $user): array
    {
        $hari = Activity::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->selectRaw('jenis, count(*) as n')
            ->groupBy('jenis')
            ->pluck('n', 'jenis');

        $nilai = [
            'xp' => (int) $hari->map(fn ($n, $jenis) => $n * (User::XP_AKTIVITAS[$jenis] ?? 0))->sum()
                + (int) Activity::where('user_id', $user->id)->whereDate('created_at', today())->sum('xp_bonus'),
            'level' => (int) ($hari['kuis'] ?? 0),
            'hafal' => DB::table('learned_words')->where('user_id', $user->id)->whereDate('created_at', today())->count(),
            'sempurna' => QuizResult::where('user_id', $user->id)->whereDate('created_at', today())->whereColumn('skor', 'total')->count(),
            'terjemah' => (int) ($hari['terjemah'] ?? 0),
        ];

        $diklaim = DB::table('misi_klaim')
            ->where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->pluck('kode')
            ->flip();

        $hasil = [];
        foreach (self::DAFTAR as $kode => [$judul, $target, $koin, $ikon]) {
            $v = $nilai[$kode] ?? 0;
            $selesai = $v >= $target;

            $hasil[] = [
                'kode' => $kode,
                'judul' => $judul,
                'target' => $target,
                'koin' => $koin,
                'ikon' => $ikon,
                'nilai' => min($v, $target),
                'persen' => (int) round(min($v, $target) / $target * 100),
                'status' => $diklaim->has($kode) ? 'diklaim' : ($selesai ? 'siap' : 'kunci'),
            ];
        }

        return $hasil;
    }

    /** Ambil hadiah. Mengembalikan jumlah koin, atau null bila belum boleh / sudah diambil. */
    public static function klaim(User $user, string $kode): ?int
    {
        $misi = collect(self::daftar($user))->firstWhere('kode', $kode);

        if (! $misi || $misi['status'] !== 'siap') {
            return null;
        }

        try {
            DB::table('misi_klaim')->insert([
                'user_id' => $user->id,
                'kode' => $kode,
                'tanggal' => today()->toDateString(),
                'koin' => $misi['koin'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            return null; // klik ganda
        }

        return $misi['koin'];
    }
}