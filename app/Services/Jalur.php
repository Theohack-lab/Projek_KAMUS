<?php

namespace App\Services;

use App\Models\User;

class Jalur
{
    public static function jumlahLevel(): int { return (int) config('jalur.jumlah_level', 10); }
    public static function jumlahSoal(): int { return (int) config('jalur.jumlah_soal', 10); }
    public static function nilaiLulus(): int { return (int) config('jalur.nilai_lulus', 7); }

    public static function bagian(string $slug): ?array
    {
        return config("jalur.bagian.$slug");
    }

    /** Peta jalur untuk satu pengguna (status tiap level: selesai | buka | kunci). */
    public static function peta(User $user): array
    {
        $progres = $user->levelProgress()->get()->keyBy(fn ($p) => $p->bagian.':'.$p->level);
        $berurutan = (bool) config('jalur.berurutan', true);
        $sekarangAda = false;
        $peta = [];

        foreach (config('jalur.bagian') as $slug => $bagian) {
            $level = [];
            $selesai = 0;

            for ($n = 1; $n <= self::jumlahLevel(); $n++) {
                $p = $progres->get("$slug:$n");
                $tuntas = $p && $p->selesai;
                $sekarang = false;

                if ($tuntas) {
                    $status = 'selesai';
                    $selesai++;
                } else {
                    $sekarang = ! $sekarangAda;
                    $sekarangAda = true;
                    $status = (! $berurutan || $sekarang) ? 'buka' : 'kunci';
                }

                $level[] = ['no' => $n, 'status' => $status, 'sekarang' => $sekarang, 'skor' => $p?->skor_terbaik];
            }

            $peta[$slug] = ['slug' => $slug, 'judul' => $bagian['judul'], 'selesai' => $selesai, 'level' => $level];
        }

        return $peta;
    }

    public static function statusLevel(User $user, string $slug, int $level): ?string
    {
        return self::peta($user)[$slug]['level'][$level - 1]['status'] ?? null;
    }

    /** Level setelah level ini (lanjut ke bagian berikutnya bila perlu). */
    public static function berikutnya(string $slug, int $level): ?array
    {
        if ($level < self::jumlahLevel()) {
            return [$slug, $level + 1];
        }

        $kunci = array_keys(config('jalur.bagian'));
        $i = array_search($slug, $kunci, true);

        return isset($kunci[$i + 1]) ? [$kunci[$i + 1], 1] : null;
    }

    // ---------- Soal ----------

    private static function butir(string $slug): array
    {
        return array_map(fn ($b) => [
            'id' => $b[0],
            'bj' => $b[1],
            'alt_id' => $b[2] ?? [],
            'alt_bj' => $b[3] ?? [],
        ], config("jalur.bagian.$slug.kosakata"));
    }

    /** Level 1 = 10 butir pertama, level terakhir = semua butir. */
    private static function ukuranKolam(int $total, int $level): int
    {
        $awal = min(10, $total);

        return (int) round($awal + ($total - $awal) * ($level - 1) / max(self::jumlahLevel() - 1, 1));
    }

    /** Butir yang baru muncul di level ini (untuk kartu "Materi level ini"). */
    public static function materi(string $slug, int $level): array
    {
        $butir = self::butir($slug);
        $akhir = self::ukuranKolam(count($butir), $level);
        $mulai = $level > 1 ? self::ukuranKolam(count($butir), $level - 1) : 0;

        return array_map(
            fn ($b) => ['id' => $b['id'], 'bj' => $b['bj']],
            array_slice($butir, $mulai, max($akhir - $mulai, 0))
        );
    }

    /** 10 soal acak (campuran pilihan ganda & esai) untuk satu level. */
    public static function soal(string $slug, int $level): array
    {
        $butir = self::butir($slug);
        $akhir = self::ukuranKolam(count($butir), $level);
        $mulai = $level > 1 ? self::ukuranKolam(count($butir), $level - 1) : 0;
        $n = self::jumlahSoal();

        $baru = range($mulai, $akhir - 1);
        shuffle($baru);
        $pilih = array_slice($baru, 0, $n);

        $sisa = array_values(array_diff(range(0, $akhir - 1), $pilih));
        shuffle($sisa);
        $pilih = array_merge($pilih, array_slice($sisa, 0, $n - count($pilih)));
        shuffle($pilih);

        $jumlahPg = random_int(4, 6);
        $tipe = array_merge(array_fill(0, $jumlahPg, 'pg'), array_fill(0, $n - $jumlahPg, 'esai'));
        shuffle($tipe);

        $soal = [];
        foreach ($pilih as $i => $idx) {
            $soal[] = self::buatSoal($butir, $butir[$idx], $tipe[$i] ?? 'pg');
        }

        return $soal;
    }

    private static function buatSoal(array $semua, array $b, string $tipe): array
    {
        $keBanjar = random_int(0, 1) === 1;
        $kolomJawab = $keBanjar ? 'bj' : 'id';
        $utama = $b[$kolomJawab];
        $diterima = array_merge([$utama], $keBanjar ? $b['alt_bj'] : $b['alt_id']);

        $soal = [
            'tipe' => $tipe,
            'kata' => $keBanjar ? $b['id'] : $b['bj'],
            'benar' => $utama,
        ];

        if ($tipe === 'esai') {
            return $soal + [
                'label' => $keBanjar ? 'Tulis dalam bahasa Banjar' : 'Tulis artinya dalam bahasa Indonesia',
                'jawaban' => $diterima,
            ];
        }

        $tolak = array_map('mb_strtolower', $diterima);
        $pengecoh = collect($semua)
            ->pluck($kolomJawab)
            ->reject(fn ($t) => in_array(mb_strtolower($t), $tolak, true))
            ->unique()
            ->shuffle()
            ->take(3);

        $opsi = $pengecoh->push($utama)->shuffle()->values();

        return $soal + [
            'label' => $keBanjar ? 'Pilih padanannya dalam bahasa Banjar' : 'Pilih artinya dalam bahasa Indonesia',
            'opsi' => $opsi,
            'jawaban' => $opsi->search($utama, true),
        ];
    }
}
