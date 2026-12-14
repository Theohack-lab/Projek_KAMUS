<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LevelProgress extends Model
{
    protected $table = 'level_progress';

    protected $fillable = ['user_id', 'bagian', 'level', 'skor_terbaik', 'selesai'];

    protected function casts(): array
    {
        return ['selesai' => 'boolean'];
    }
}