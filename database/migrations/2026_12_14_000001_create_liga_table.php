<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('liga_keanggotaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('minggu');                       // hari Senin awal pekan
            $table->string('pangkat', 20);
            $table->unsignedSmallInteger('grup');         // nomor grup di pangkat itu
            $table->unsignedInteger('xp_akhir')->nullable();
            $table->unsignedSmallInteger('posisi')->nullable();
            $table->string('hasil', 10)->nullable();      // naik | tetap | turun
            $table->timestamps();

            $table->unique(['user_id', 'minggu']);
            $table->index(['minggu', 'pangkat', 'grup']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('liga_keanggotaan');
    }
};