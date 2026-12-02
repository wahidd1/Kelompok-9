<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
<<<<<<< HEAD
    public function up(): void
    {
        if (! Schema::hasTable('jawaban_pengguna')) {
            Schema::create('jawaban_pengguna', function (Blueprint $table) {
                $table->id('id_jawaban');
                $table->foreignId('id_hasil')->constrained('hasil_kuis', 'id_hasil')->cascadeOnDelete();
                $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
                $table->foreignId('id_pertanyaan')->constrained('pertanyaan', 'id_pertanyaan')->cascadeOnDelete();
                $table->foreignId('id_pilihan')->constrained('pilihan_jawaban', 'id_pilihan')->cascadeOnDelete();
                $table->dateTime('waktu_jawab')->useCurrent();
            });
        }
    }

=======
    /**
     * Run the migrations.
     */
public function up(): void
{
Schema::create('jawaban_pengguna', function (Blueprint $table) {
$table->id('id_jawaban');
$table->foreignId('id_hasil')->constrained('hasil_kuis', 'id_hasil')->cascadeOnDelete();
$table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
$table->foreignId('id_pertanyaan')->constrained('pertanyaan', 'id_pertanyaan')->cascadeOnDelete();
$table->foreignId('id_pilihan')->constrained('pilihan_jawaban', 'id_pilihan')->cascadeOnDelete();
$table->dateTime('waktu_jawab')->useCurrent();
});
}

    /**
     * Reverse the migrations.
     */
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    public function down(): void
    {
        Schema::dropIfExists('jawaban_pengguna');
    }
};
