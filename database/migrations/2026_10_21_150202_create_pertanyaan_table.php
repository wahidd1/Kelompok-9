<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pertanyaan')) {
            Schema::create('pertanyaan', function (Blueprint $table) {
                $table->id('id_pertanyaan');
                $table->foreignId('id_kuis')->constrained('kuis', 'id_kuis')->cascadeOnDelete();
                $table->text('pertanyaan');
                $table->enum('tipe', ['pilihan_ganda'])->default('pilihan_ganda');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pertanyaan');
    }
};
