<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kopi (energi) & ramuan milik tiap pengguna
        Schema::create('toko_pengguna', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('kopi')->default(30);
            $table->dateTime('kopi_pada')->nullable();      // kapan kopi terakhir dihitung (untuk isi ulang otomatis)
            $table->unsignedSmallInteger('ramuan')->default(0); // jumlah ramuan di tas
            $table->dateTime('ramuan_sampai')->nullable();      // ramuan aktif sampai kapan
            $table->timestamps();
        });

        // Catatan koin di luar hadiah misi: pembelian (negatif) dan hadiah peti (positif)
        Schema::create('koin_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('jumlah');
            $table->string('alasan');
            $table->timestamps();
        });

        // XP tambahan saat ramuan aktif
        Schema::table('activities', function (Blueprint $table) {
            $table->unsignedSmallInteger('xp_bonus')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('activities', fn (Blueprint $table) => $table->dropColumn('xp_bonus'));
        Schema::dropIfExists('koin_log');
        Schema::dropIfExists('toko_pengguna');
    }
};