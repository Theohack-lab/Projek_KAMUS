<?php

namespace App\Models;

use App\Services\Toko;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['user_id', 'jenis', 'judul', 'info', 'teks_asal', 'teks_hasil', 'xp_bonus'];

    protected static function booted(): void
    {
        // Ramuan Dobel XP aktif -> XP aktivitas ini digandakan
        static::creating(function (Activity $a) {
            if ($a->xp_bonus === null && Toko::ramuanAktif((int) $a->user_id)) {
                $a->xp_bonus = User::XP_AKTIVITAS[$a->jenis] ?? 0;
            }
        });
    }

    public function waktuLabel(): string
    {
        if ($this->created_at->isToday()) {
            return 'Hari ini';
        }

        if ($this->created_at->isYesterday()) {
            return 'Kemarin';
        }

        return $this->created_at->diffForHumans();
    }

    /** Huruf untuk ikon aktivitas: K (kuis), T (terjemah), B (belajar). */
    public function inisial(): string
    {
        return mb_strtoupper(mb_substr($this->jenis, 0, 1));
    }

    public function xp(): int
    {
        return (User::XP_AKTIVITAS[$this->jenis] ?? 0) + (int) $this->xp_bonus;
    }
}