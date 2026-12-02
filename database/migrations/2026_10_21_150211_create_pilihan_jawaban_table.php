<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pilihan_jawaban')) {
            Schema::create('pilihan_jawaban', function (Blueprint $table) {
                $table->id('id_pilihan');
                $table->foreignId('id_pertanyaan')->constrained('pertanyaan', 'id_pertanyaan')->cascadeOnDelete();
                $table->string('opsi');
                $table->boolean('is_benar')->default(false);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pilihan_jawaban');
    }
};
