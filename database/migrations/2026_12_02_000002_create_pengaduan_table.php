<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pengaduan')) {
            Schema::create('pengaduan', function (Blueprint $table) {
                $table->id('id_pengaduan');
                $table->string('nama', 100)->nullable();
                $table->string('email', 150)->nullable();
                $table->string('kategori', 50);
                $table->text('isi');
                $table->string('status', 20)->default('baru');
                $table->timestamp('tanggal')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
