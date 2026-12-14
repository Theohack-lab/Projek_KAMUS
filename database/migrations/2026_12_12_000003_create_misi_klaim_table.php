<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hadiah misi harian yang sudah diambil. Saldo koin = jumlah kolom `koin`.
        Schema::create('misi_klaim', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kode', 30);
            $table->date('tanggal');
            $table->unsignedSmallInteger('koin');
            $table->timestamps();

            $table->unique(['user_id', 'kode', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('misi_klaim');
    }
};