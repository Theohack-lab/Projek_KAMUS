<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('level_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('bagian', 60);
            $table->unsignedTinyInteger('level');
            $table->unsignedTinyInteger('skor_terbaik')->default(0);
            $table->boolean('selesai')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'bagian', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('level_progress');
    }
};