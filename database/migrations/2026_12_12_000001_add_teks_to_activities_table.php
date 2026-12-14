<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menyimpan teks asal & hasil terjemahan untuk panel "Riwayat terjemahan"
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->string('teks_asal', 500)->nullable()->after('info');
            $table->string('teks_hasil', 1000)->nullable()->after('teks_asal');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn(['teks_asal', 'teks_hasil']);
        });
    }
};
