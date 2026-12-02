<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
<<<<<<< HEAD
    public function up(): void
    {
        if (! Schema::hasTable('kuis')) {
            Schema::create('kuis', function (Blueprint $table) {
                $table->id('id_kuis');
                $table->foreignId('id_admin')->constrained('admin', 'id_admin');
                $table->string('judul');
                $table->text('deskripsi')->nullable();
                $table->dateTime('tanggal')->useCurrent();
            });
        }
    }

=======
    /**
     * Run the migrations.
     */
   public function up(): void
{
        Schema::create('kuis', function (Blueprint $table) {
        $table->id('id_kuis');
        $table->foreignId('id_admin')->constrained('admin', 'id_admin');
        $table->string('judul');
        $table->text('deskripsi')->nullable();
        $table->dateTime('tanggal')->useCurrent();
    });
 }

    /**
     * Reverse the migrations.
     */
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    public function down(): void
    {
        Schema::dropIfExists('kuis');
    }
};
