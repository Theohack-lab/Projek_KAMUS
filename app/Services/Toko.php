<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Toko: kopi (energi belajar), ramuan dobel XP, dan peti misteri. Dibayar dengan koin. */
class Toko
{
    public const MAKS_KOPI = 30;
    public const DETIK_ISI = 600;     // 1 kopi tiap 10 menit
    public const DETIK_RAMUAN = 300;  // ramuan aktif 5 menit

    /** kunci => data item. tipe: kopi | kopi_penuh | ramuan | peti */
    public const KATALOG = [
        'kopi-3' => ['nama' => 'Secangkir Kopi', 'deskripsi' => 'Tambah 3 kopi energi untuk belajar.', 'harga' => 15, 'tipe' => 'kopi', 'jumlah' => 3, 'ikon' => 'kopi', 'kategori' => 'energi'],
        'kopi-10' => ['nama' => 'Teko Kopi', 'deskripsi' => 'Tambah 10 kopi energi untuk belajar.', 'harga' => 40, 'tipe' => 'kopi', 'jumlah' => 10, 'ikon' => 'teko', 'kategori' => 'energi', 'label' => 'Hemat 10'],
        'kopi-penuh' => ['nama' => 'Termos Penuh', 'deskripsi' => 'Isi kopi energi sampai penuh (30).', 'harga' => 75, 'tipe' => 'kopi_penuh', 'jumlah' => 30, 'ikon' => 'termos', 'kategori' => 'energi'],
        'ramuan-1' => ['nama' => 'Ramuan Dobel XP', 'deskripsi' => 'XP yang kamu dapat jadi 2 kali lipat selama 5 menit setelah dipakai.', 'harga' => 60, 'tipe' => 'ramuan', 'jumlah' => 1, 'ikon' => 'ramuan', 'kategori' => 'ramuan'],
        'ramuan-3' => ['nama' => 'Paket 3 Ramuan', 'deskripsi' => 'Tiga Ramuan Dobel XP sekaligus. Lebih murah.', 'harga' => 150, 'tipe' => 'ramuan', 'jumlah' => 3, 'ikon' => 'ramuan', 'kategori' => 'ramuan', 'label' => 'Hemat 30'],
        'peti' => ['nama' => 'Peti Misteri', 'deskripsi' => 'Langsung dibuka. Isinya acak: koin, kopi, atau ramuan.', 'harga' => 50, 'tipe' => 'peti', 'jumlah' => 1, 'ikon' => 'peti', 'kategori' => 'peti'],
    ];

    /** [jenis, jumlah, bobot]. Rata-rata isinya sedikit di bawah harga peti. */
    private const HADIAH_PETI = [
        ['koin', 20, 30], ['koin', 40, 25], ['koin', 70, 15], ['koin', 100, 5],
        ['kopi', 5, 15], ['ramuan', 1, 10],
    ];

    // ---------- Keadaan pengguna ----------

    /** Baris toko pengguna (dibuat bila belum ada), dengan kopi yang sudah diisi ulang otomatis. */
    public static function baris(int $userId): object
    {
        DB::table('toko_pengguna')->insertOrIgnore([
            'user_id' => $userId, 'kopi' => self::MAKS_KOPI, 'kopi_pada' => now(), 'ramuan' => 0,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $r = DB::table('toko_pengguna')->where('user_id', $userId)->first();
        $kopi = (int) $r->kopi;

        if ($kopi < self::MAKS_KOPI) {
            $pada = Carbon::parse($r->kopi_pada);
            $tambah = intdiv(max(0, now()->timestamp - $pada->timestamp), self::DETIK_ISI);

            if ($tambah > 0) {
                $kopi = min(self::MAKS_KOPI, $kopi + $tambah);
                $pada = $kopi >= self::MAKS_KOPI ? now() : $pada->copy()->addSeconds($tambah * self::DETIK_ISI);
                DB::table('toko_pengguna')->where('user_id', $userId)->update(['kopi' => $kopi, 'kopi_pada' => $pada, 'updated_at' => now()]);
                $r->kopi = $kopi;
                $r->kopi_pada = $pada->toDateTimeString();
            }
        }

        return $r;
    }

    /** @return array{kopi:int, maks:int, detik:?int, ramuan:int, ramuan_sisa:int} */
    public static function status(User $user): array
    {
        $r = self::baris($user->id);
        $kopi = (int) $r->kopi;
        $detik = null;

        if ($kopi < self::MAKS_KOPI) {
            $lalu = max(0, now()->timestamp - Carbon::parse($r->kopi_pada)->timestamp);
            $detik = max(1, self::DETIK_ISI - $lalu);
        }

        return [
            'kopi' => $kopi,
            'maks' => self::MAKS_KOPI,
            'detik' => $detik,
            'ramuan' => (int) $r->ramuan,
            'ramuan_sisa' => $r->ramuan_sampai ? max(0, Carbon::parse($r->ramuan_sampai)->timestamp - now()->timestamp) : 0,
        ];
    }

    public static function ramuanAktif(int $userId): bool
    {
        return DB::table('toko_pengguna')->where('user_id', $userId)->where('ramuan_sampai', '>', now())->exists();
    }

    // ---------- Kopi ----------

    /** Pakai 1 kopi. false bila kopi habis. */
    public static function pakaiKopi(User $user): bool
    {
        return DB::transaction(function () use ($user) {
            $r = self::baris($user->id);

            if ((int) $r->kopi < 1) {
                return false;
            }

            // Dari penuh -> mulai hitung isi ulang dari sekarang
            $pada = (int) $r->kopi >= self::MAKS_KOPI ? now() : $r->kopi_pada;

            DB::table('toko_pengguna')->where('user_id', $user->id)
                ->update(['kopi' => DB::raw('kopi - 1'), 'kopi_pada' => $pada, 'updated_at' => now()]);

            return true;
        });
    }

    // ---------- Ramuan ----------

    public static function pakaiRamuan(User $user): void
    {
        DB::transaction(function () use ($user) {
            $r = self::baris($user->id);

            if ((int) $r->ramuan < 1) {
                throw new RuntimeException('Kamu belum punya ramuan.');
            }

            if ($r->ramuan_sampai && Carbon::parse($r->ramuan_sampai)->isFuture()) {
                throw new RuntimeException('Ramuan sedang aktif. Tunggu sampai habis dulu.');
            }

            DB::table('toko_pengguna')->where('user_id', $user->id)->update([
                'ramuan' => DB::raw('ramuan - 1'),
                'ramuan_sampai' => now()->addSeconds(self::DETIK_RAMUAN),
                'updated_at' => now(),
            ]);
        });
    }

    // ---------- Beli ----------

    /**
     * Beli satu item. Mengembalikan isi peti (jenis, jumlah) bila yang dibeli peti, selain itu null.
     *
     * @throws RuntimeException pesan siap tampil ke pengguna
     */
    public static function beli(User $user, string $kunci): ?array
    {
        $item = self::KATALOG[$kunci] ?? throw new RuntimeException('Item tidak ditemukan.');

        return DB::transaction(function () use ($user, $kunci, $item) {
            $r = self::baris($user->id);
            $kopi = (int) $r->kopi;

            if ($user->koin() < $item['harga']) {
                throw new RuntimeException('Koinmu belum cukup.');
            }

            if (in_array($item['tipe'], ['kopi', 'kopi_penuh'], true) && $kopi >= self::MAKS_KOPI) {
                throw new RuntimeException('Kopimu sudah penuh.');
            }

            self::catatKoin($user->id, -$item['harga'], 'Beli '.$item['nama']);
            $hadiah = null;

            switch ($item['tipe']) {
                case 'kopi':
                case 'kopi_penuh':
                    self::setKopi($user->id, min(self::MAKS_KOPI, $kopi + $item['jumlah']));
                    break;
                case 'ramuan':
                    DB::table('toko_pengguna')->where('user_id', $user->id)->increment('ramuan', $item['jumlah']);
                    break;
                case 'peti':
                    $hadiah = self::bukaPeti($user->id, $kopi);
                    break;
            }

            return $hadiah;
        });
    }

    private static function bukaPeti(int $userId, int $kopi): array
    {
        // Kopi sudah penuh -> hadiah kopi tidak ikut diundi
        $daftar = array_values(array_filter(self::HADIAH_PETI, fn ($h) => ! ($h[0] === 'kopi' && $kopi >= self::MAKS_KOPI)));
        $dadu = random_int(1, array_sum(array_column($daftar, 2)));

        foreach ($daftar as [$jenis, $jumlah, $bobot]) {
            $dadu -= $bobot;
            if ($dadu <= 0) {
                break;
            }
        }

        match ($jenis) {
            'koin' => self::catatKoin($userId, $jumlah, 'Hadiah Peti Misteri'),
            'kopi' => self::setKopi($userId, min(self::MAKS_KOPI, $kopi + $jumlah)),
            'ramuan' => DB::table('toko_pengguna')->where('user_id', $userId)->increment('ramuan', $jumlah),
        };

        return ['jenis' => $jenis, 'jumlah' => $jumlah];
    }

    private static function setKopi(int $userId, int $kopi): void
    {
        DB::table('toko_pengguna')->where('user_id', $userId)->update(['kopi' => $kopi, 'updated_at' => now()]);
    }

    private static function catatKoin(int $userId, int $jumlah, string $alasan): void
    {
        DB::table('koin_log')->insert([
            'user_id' => $userId, 'jumlah' => $jumlah, 'alasan' => $alasan,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}