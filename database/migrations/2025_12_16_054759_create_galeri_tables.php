<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('galeri_tables', function (Blueprint $table) {
            $table->id();
            $table->string('nama_koleksi');
            $table->foreignid('nama')->constrained('kategori_koleksi');
            $table->foreignid('deskripsi')->constrained('kategori_koleksi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeri_tables');
    }
};
