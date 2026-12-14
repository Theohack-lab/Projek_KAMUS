<?php

namespace App\Services;

use App\Models\Word;

/**
 * Penerjemah berbasis kamus (kata per kata, dengan pencocokan frasa
 * terpanjang sampai 3 kata). Kata yang tidak ada di kamus dibiarkan apa adanya.
 */
class Penerjemah
{
    /**
     * @param  string  $arah    'id-banjar' atau 'banjar-id'
     * @param  string  $dialek  'kuala' atau 'hulu'
     * @return array{hasil: string, kata: array<int, array{asal: string, arti: string}>}
     */
    public function terjemahkan(string $teks, string $arah = 'id-banjar', string $dialek = 'kuala'): array
    {
        $kamus = $this->susunKamus($arah, $dialek);

        preg_match_all('/[\p{L}\p{N}]+(?:[\'’-][\p{L}\p{N}]+)*|\s+|[^\p{L}\p{N}\s]/u', $teks, $cocok);
        $token = $cocok[0];
        $jumlah = count($token);

        $hasil = '';
        $kata = [];
        $i = 0;

        while ($i < $jumlah) {
            if (! $this->adalahKata($token[$i])) {
                $hasil .= $token[$i];
                $i++;

                continue;
            }

            $ketemu = false;

            for ($panjang = 3; $panjang >= 1; $panjang--) {
                $indeks = $this->ambilKata($token, $i, $panjang);

                if ($indeks === null) {
                    continue;
                }

                $frasa = mb_strtolower(implode(' ', array_map(fn ($k) => $token[$k], $indeks)));

                if (! isset($kamus[$frasa])) {
                    continue;
                }

                $asli = $token[$indeks[0]];
                $arti = $kamus[$frasa];

                if ($this->diawaliHurufBesar($asli)) {
                    $arti = mb_strtoupper(mb_substr($arti, 0, 1)).mb_substr($arti, 1);
                }

                $hasil .= $arti;
                $kata[mb_strtolower($frasa)] = ['asal' => $frasa, 'arti' => mb_strtolower($arti)];
                $i = end($indeks) + 1;
                $ketemu = true;

                break;
            }

            if (! $ketemu) {
                $hasil .= $token[$i];
                $i++;
            }
        }

        return ['hasil' => $hasil, 'kata' => array_values($kata)];
    }

    /** @return array<string, string> */
    private function susunKamus(string $arah, string $dialek): array
    {
        $kamus = [];

        foreach (Word::orderBy('id')->get() as $w) {
            if ($arah === 'id-banjar') {
                $kamus[mb_strtolower($w->indonesia)] ??= $w->banjar($dialek);

                continue;
            }

            $kamus[mb_strtolower($w->banjar_kuala)] ??= $w->indonesia;

            if ($w->banjar_hulu) {
                $kamus[mb_strtolower($w->banjar_hulu)] ??= $w->indonesia;
            }
        }

        return $kamus;
    }

    private function adalahKata(string $token): bool
    {
        return (bool) preg_match('/^[\p{L}\p{N}]/u', $token);
    }

    private function diawaliHurufBesar(string $kata): bool
    {
        $awal = mb_substr($kata, 0, 1);

        return $awal !== mb_strtolower($awal);
    }

    /**
     * Ambil indeks $panjang token kata berurutan (dipisah satu spasi) mulai dari $mulai.
     *
     * @return int[]|null
     */
    private function ambilKata(array $token, int $mulai, int $panjang): ?array
    {
        $indeks = [$mulai];
        $j = $mulai + 1;

        while (count($indeks) < $panjang) {
            if (! isset($token[$j + 1])) {
                return null;
            }

            if (trim($token[$j]) === '' && $this->adalahKata($token[$j + 1])) {
                $indeks[] = $j + 1;
                $j += 2;
            } else {
                return null;
            }
        }

        return $indeks;
    }
}
