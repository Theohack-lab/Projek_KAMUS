<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Liga mingguan: pemain asli dibagi ke grup (maks. 30 orang) per pangkat.
 * Pekan berjalan Senin 00.00 sampai Minggu 24.00 (zona waktu aplikasi).
 * Penutupan pekan dihitung malas (saat ada yang membuka halaman Peringkat).
 */
class Liga
{
    /** Batas XP minimal dalam 1 pekan supaya TIDAK turun dari pangkat itu. */
    public const PANGKAT = [
        'perunggu'    => ['nama' => 'Perunggu',    'bertahan' => 0],
        'perak'       => ['nama' => 'Perak',       'bertahan' => 100],
        'emas'        => ['nama' => 'Emas',        'bertahan' => 180],
        'platinum'    => ['nama' => 'Platinum',    'bertahan' => 300],
        'berlian'     => ['nama' => 'Berlian',     'bertahan' => 450],
        'master'      => ['nama' => 'Master',      'bertahan' => 700],
        'grandmaster' => ['nama' => 'Grandmaster', 'bertahan' => 1000],
    ];

    public const URUTAN = ['perunggu', 'perak', 'emas', 'platinum', 'berlian', 'master', 'grandmaster'];

    public const UKURAN_GRUP = 30;

    /** Jumlah posisi teratas yang berhak naik (jika XP-nya juga cukup). */
    public const JUMLAH_NAIK = 5;

    public static function awalPekan(): Carbon
    {
        return now()->startOfWeek(Carbon::MONDAY)->startOfDay();
    }

    public static function sisaDetik(): int
    {
        return max(0, self::awalPekan()->addWeek()->getTimestamp() - now()->getTimestamp());
    }

    public static function bertahan(string $pangkat): int
    {
        return self::PANGKAT[$pangkat]['bertahan'];
    }

    public static function berikutnya(string $pangkat): ?string
    {
        return self::URUTAN[array_search($pangkat, self::URUTAN, true) + 1] ?? null;
    }

    // ---------- Keanggotaan ----------

    /** Baris keanggotaan pemain untuk pekan ini (dibuat kalau belum ada). */
    public static function keanggotaan(User $user): object
    {
        $minggu = self::awalPekan();
        $kueri = fn () => DB::table('liga_keanggotaan')
            ->where('user_id', $user->id)->where('minggu', $minggu->toDateString());

        if ($baris = $kueri()->first()) {
            return $baris;
        }

        $pangkat = self::pangkatBaru($user->id, $minggu);
        $grup = self::cariGrup($minggu, $pangkat);

        DB::table('liga_keanggotaan')->insertOrIgnore([
            'user_id' => $user->id,
            'minggu' => $minggu->toDateString(),
            'pangkat' => $pangkat,
            'grup' => $grup,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $kueri()->first();
    }

    /** Pangkat di awal pekan, dari hasil pekan terakhir yang pernah diikuti. */
    private static function pangkatBaru(int $userId, Carbon $mingguIni): string
    {
        $terakhir = DB::table('liga_keanggotaan')
            ->where('user_id', $userId)->where('minggu', '<', $mingguIni->toDateString())
            ->orderByDesc('minggu')->first();

        if (! $terakhir) {
            return self::URUTAN[0];
        }

        if ($terakhir->hasil === null) {
            self::tutupGrup($terakhir->minggu, $terakhir->pangkat, $terakhir->grup);
            $terakhir = DB::table('liga_keanggotaan')->find($terakhir->id);
        }

        $pangkat = self::setelah($terakhir->pangkat, $terakhir->hasil);

        // Pekan yang dilewati (tidak membuka Peringkat) dihitung dari XP sebenarnya.
        $cek = Carbon::parse($terakhir->minggu)->addWeek();
        while ($cek->lt($mingguIni)) {
            $xp = self::xpMinggu($userId, $cek->copy());
            $pangkat = self::setelah($pangkat, $xp < self::bertahan($pangkat) ? 'turun' : 'tetap');
            $cek->addWeek();
        }

        return $pangkat;
    }

    private static function cariGrup(Carbon $minggu, string $pangkat): int
    {
        $grup = DB::table('liga_keanggotaan')
            ->where('minggu', $minggu->toDateString())->where('pangkat', $pangkat)
            ->selectRaw('grup, count(*) as n')->groupBy('grup')->orderBy('grup')->get();

        foreach ($grup as $g) {
            if ($g->n < self::UKURAN_GRUP) {
                return (int) $g->grup;
            }
        }

        return (int) ($grup->max('grup') ?? 0) + 1;
    }

    public static function setelah(string $pangkat, ?string $hasil): string
    {
        $i = array_search($pangkat, self::URUTAN, true);
        $i += match ($hasil) { 'naik' => 1, 'turun' => -1, default => 0 };

        return self::URUTAN[max(0, min($i, count(self::URUTAN) - 1))];
    }

    // ---------- Penutupan pekan ----------

    public static function tentukan(string $pangkat, int $posisi, int $xp): string
    {
        $depan = self::berikutnya($pangkat);

        if ($depan && $posisi <= self::JUMLAH_NAIK && $xp > 0 && $xp >= self::bertahan($depan)) {
            return 'naik';
        }

        return $xp < self::bertahan($pangkat) ? 'turun' : 'tetap';
    }

    /** Tutup satu grup yang pekannya sudah lewat: simpan XP akhir, posisi, hasil. */
    public static function tutupGrup(string $minggu, string $pangkat, int $grup): void
    {
        $mulai = Carbon::parse($minggu)->startOfDay();

        if ($mulai->copy()->addWeek()->gt(now())) {
            return; // pekan belum berakhir
        }

        DB::transaction(function () use ($minggu, $pangkat, $grup, $mulai) {
            $anggota = DB::table('liga_keanggotaan')
                ->where('minggu', $minggu)->where('pangkat', $pangkat)->where('grup', $grup)
                ->whereNull('hasil')->get();

            if ($anggota->isEmpty()) {
                return;
            }

            $xp = self::xpBanyak($anggota->pluck('user_id')->all(), $mulai);

            $urut = $anggota->sortBy([
                fn ($a, $b) => ($xp[$b->user_id] ?? 0) <=> ($xp[$a->user_id] ?? 0),
                fn ($a, $b) => $a->user_id <=> $b->user_id,
            ])->values();

            foreach ($urut as $i => $a) {
                $nilai = $xp[$a->user_id] ?? 0;
                DB::table('liga_keanggotaan')->where('id', $a->id)->update([
                    'xp_akhir' => $nilai,
                    'posisi' => $i + 1,
                    'hasil' => self::tentukan($pangkat, $i + 1, $nilai),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    // ---------- XP pekanan ----------

    /** @return array<int,int> user_id => XP dalam pekan yang dimulai $mulai */
    public static function xpBanyak(array $ids, Carbon $mulai): array
    {
        $akhir = $mulai->copy()->addWeek();

        $hasil = [];
        $baris = DB::table('activities')
            ->whereIn('user_id', $ids)
            ->where('created_at', '>=', $mulai->toDateTimeString())
            ->where('created_at', '<', $akhir->toDateTimeString())
            ->selectRaw('user_id, jenis, count(*) as n, coalesce(sum(xp_bonus), 0) as bonus')
            ->groupBy('user_id', 'jenis')->get();

        foreach ($baris as $r) {
            $hasil[$r->user_id] = ($hasil[$r->user_id] ?? 0)
                + $r->n * (User::XP_AKTIVITAS[$r->jenis] ?? 0) + (int) $r->bonus;
        }

        return $hasil;
    }

    public static function xpMinggu(int $userId, Carbon $mulai): int
    {
        return self::xpBanyak([$userId], $mulai)[$userId] ?? 0;
    }

    // ---------- Data untuk halaman ----------

    /** @return array<string,mixed> */
    public static function halaman(User $user): array
    {
        $saya = self::keanggotaan($user);
        $mulai = self::awalPekan();

        $anggota = DB::table('liga_keanggotaan')
            ->join('users', 'users.id', '=', 'liga_keanggotaan.user_id')
            ->where('liga_keanggotaan.minggu', $mulai->toDateString())
            ->where('liga_keanggotaan.pangkat', $saya->pangkat)
            ->where('liga_keanggotaan.grup', $saya->grup)
            ->get(['users.id', 'users.name']);

        $xp = self::xpBanyak($anggota->pluck('id')->all(), $mulai);

        $papan = $anggota
            ->map(fn ($a) => (object) [
                'id' => $a->id,
                'nama' => $a->name,
                'inisial' => (new User(['name' => $a->name]))->inisial(),
                'xp' => $xp[$a->id] ?? 0,
                'saya' => $a->id === $user->id,
            ])
            ->sortBy([fn ($a, $b) => $b->xp <=> $a->xp, fn ($a, $b) => $a->id <=> $b->id])
            ->values()
            ->each(fn ($a, $i) => $a->posisi = $i + 1);

        $aku = $papan->firstWhere('saya', true);

        $lalu = DB::table('liga_keanggotaan')
            ->where('user_id', $user->id)->where('minggu', '<', $mulai->toDateString())
            ->whereNotNull('hasil')->orderByDesc('minggu')->first();

        return [
            'pangkat' => $saya->pangkat,
            'grup' => $saya->grup,
            'papan' => $papan,
            'aku' => $aku,
            'lalu' => $lalu,
            'sisa' => self::sisaDetik(),
        ];
    }
}