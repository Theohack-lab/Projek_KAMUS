<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

#[Fillable(['name', 'email', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** XP yang didapat per jenis aktivitas. */
    public const XP_AKTIVITAS = ['kuis' => 30, 'belajar' => 20, 'terjemah' => 5];

    /** Batas XP untuk naik ke level berikutnya (indeks 0 = Level 1). */
    public const AMBANG_LEVEL = [0, 100, 350, 750, 1500, 2500, 4000, 6000];

    private const HARI = [
        1 => ['Sen', 'Senin'], 2 => ['Sel', 'Selasa'], 3 => ['Rab', 'Rabu'], 4 => ['Kam', 'Kamis'],
        5 => ['Jum', 'Jum’at'], 6 => ['Sab', 'Sabtu'], 7 => ['Min', 'Minggu'],
    ];

    private ?int $xpTersimpan = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Kata yang sudah dihafal pengguna. */
    public function learnedWords(): BelongsToMany
    {
        return $this->belongsToMany(Word::class, 'learned_words')->withTimestamps();
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function levelProgress(): HasMany
    {
        return $this->hasMany(LevelProgress::class);
    }

    public function quizResults(): HasMany
    {
        return $this->hasMany(QuizResult::class);
    }

    /** Inisial untuk avatar, contoh "Aulia Putri" -> "AP". */
    public function inisial(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode('');
    }

    /** URL foto profil, null kalau belum upload. */
    public function urlFoto(): ?string
    {
        return $this->foto ? asset('foto-profil/'.$this->foto) : null;
    }

    public function namaDepan(): string
    {
        return preg_split('/\s+/', trim($this->name))[0] ?? $this->name;
    }

    // ---------- XP & level ----------

    public function xp(): int
    {
        return $this->xpTersimpan ??= (int) $this->activities()
            ->selectRaw('jenis, count(*) as n, coalesce(sum(xp_bonus), 0) as bonus')
            ->groupBy('jenis')
            ->get()
            ->sum(fn ($r) => $r->n * (self::XP_AKTIVITAS[$r->jenis] ?? 0) + $r->bonus);
    }

    public function level(): int
    {
        $level = 1;

        foreach (self::AMBANG_LEVEL as $i => $batas) {
            if ($this->xp() >= $batas) {
                $level = $i + 1;
            }
        }

        return $level;
    }

    public function namaLevel(): string
    {
        return match (true) {
            $this->level() <= 1 => 'Pemula',
            $this->level() === 2 => 'Pelajar',
            $this->level() === 3 => 'Penjelajah',
            default => 'Anak Banua',
        };
    }

    /** XP yang dibutuhkan untuk level berikutnya. */
    public function xpTarget(): int
    {
        return self::AMBANG_LEVEL[$this->level()] ?? $this->xp();
    }

    public function xpSisa(): int
    {
        return max($this->xpTarget() - $this->xp(), 0);
    }

    public function xpPersen(): int
    {
        return $this->xpTarget() > 0 ? min(100, (int) round($this->xp() / $this->xpTarget() * 100)) : 100;
    }

    /** Saldo koin = hadiah misi yang diambil + catatan koin (pembelian negatif, hadiah peti positif). */
    public function koin(): int
    {
        return (int) DB::table('misi_klaim')->where('user_id', $this->id)->sum('koin')
            + (int) DB::table('koin_log')->where('user_id', $this->id)->sum('jumlah');
    }

    // ---------- Ringkasan belajar ----------
    /** @return array{totalKata:int, dipelajari:int, persen:int, rataKuis:int, terjemahan:int} */
    public function ringkasan(): array
    {
        $totalKata = Word::count();
        $dipelajari = $this->learnedWords()->count();
        $hasilKuis = $this->quizResults()->get(['skor', 'total']);

        return [
            'totalKata' => $totalKata,
            'dipelajari' => $dipelajari,
            'persen' => $totalKata > 0 ? (int) round($dipelajari / $totalKata * 100) : 0,
            'rataKuis' => $hasilKuis->isEmpty()
                ? 0
                : (int) round($hasilKuis->avg(fn ($q) => $q->skor / max($q->total, 1) * 100)),
            'terjemahan' => $this->activities()->where('jenis', 'terjemah')->count(),
        ];
    }

    /** Jumlah kata yang sudah dihafal per topik (kategori). */
    public function hafalPerTopik(): Collection
    {
        return $this->kueriHafal()
            ->select('words.kategori', DB::raw('count(*) as n'))
            ->groupBy('words.kategori')
            ->pluck('n', 'kategori');
    }

    /** Topik dari kata yang terakhir dihafal. */
    public function topikTerakhir(): ?string
    {
        return $this->kueriHafal()->orderByDesc('learned_words.created_at')->value('words.kategori');
    }

    private function kueriHafal()
    {
        return DB::table('learned_words')
            ->join('words', 'words.id', '=', 'learned_words.word_id')
            ->where('learned_words.user_id', $this->id);
    }

    // ---------- Streak ----------

    private function tanggalAktif(): Collection
    {
        return $this->activities()
            ->orderByDesc('created_at')
            ->pluck('created_at')
            ->map(fn ($tanggal) => $tanggal->toDateString())
            ->unique()
            ->values();
    }

    /** Jumlah hari berturut-turut (sampai hari ini/kemarin) yang ada aktivitasnya. */
    public function hariBeruntun(): int
    {
        $hari = $this->tanggalAktif();
        $cek = now()->startOfDay();

        if (! $hari->contains($cek->toDateString())) {
            $cek = $cek->subDay();
        }

        $beruntun = 0;

        while ($hari->contains($cek->toDateString())) {
            $beruntun++;
            $cek = $cek->subDay();
        }

        return $beruntun;
    }

    /** 7 hari terakhir (hari ini paling kanan) beserta status aktifnya. */
    public function pekan(int $jumlah = 7): Collection
    {
        $aktif = $this->tanggalAktif()->flip();

        return collect(range($jumlah - 1, 0))->map(function ($mundur) use ($aktif) {
            $hari = now()->subDays($mundur);
            [$singkat, $penuh] = self::HARI[$hari->dayOfWeekIso];

            return [
                'singkat' => $singkat,
                'penuh' => $penuh,
                'aktif' => $aktif->has($hari->toDateString()),
                'hariIni' => $mundur === 0,
            ];
        });
    }

    // ---------- Lencana ----------

    /** Syarat lencana boleh diubah sesuka hati. */
    public function lencana(array $ringkas): array
    {
        $jumlahKuis = $this->quizResults()->count();

        return [
            ['nama' => 'Sarigading', 'ikon' => 'motif-sarigading', 'syarat' => 'Hafalkan 1 kata', 'terbuka' => $ringkas['dipelajari'] >= 1],
            ['nama' => 'Bayam Raja', 'ikon' => 'motif-bayam-raja', 'syarat' => 'Selesaikan 1 kuis', 'terbuka' => $jumlahKuis >= 1],
            ['nama' => 'Kambang Kacang', 'ikon' => 'motif-kambang-kacang', 'syarat' => 'Terjemahkan 10 kalimat', 'terbuka' => $ringkas['terjemahan'] >= 10],
            ['nama' => 'Naga Balimbur', 'ikon' => 'motif-naga-balimbur', 'syarat' => 'Hafalkan 50 kata', 'terbuka' => $ringkas['dipelajari'] >= 50],
            ['nama' => 'Bintang Bahambur', 'ikon' => 'motif-bintang-bahambur', 'syarat' => 'Rata-rata kuis 90% (minimal 3 kuis)', 'terbuka' => $jumlahKuis >= 3 && $ringkas['rataKuis'] >= 90],
            ['nama' => 'Hiris Gagatas', 'ikon' => 'motif-hiris-gagatas', 'syarat' => 'Belajar 7 hari berturut-turut', 'terbuka' => $this->hariBeruntun() >= 7],
        ];
    }
}
