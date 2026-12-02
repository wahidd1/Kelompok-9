<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('statistik')) {
            Schema::create('statistik', function (Blueprint $table) {
                $table->id('id_statistik');
                $table->string('indikator', 80);
                $table->unsignedSmallInteger('tahun');
                $table->decimal('nilai', 8, 2);
                $table->string('sumber')->nullable();
                $table->unique(['indikator', 'tahun']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('statistik');
    }
};
