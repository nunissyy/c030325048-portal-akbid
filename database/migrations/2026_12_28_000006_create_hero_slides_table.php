<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel slide hero beranda.
     */
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('badge')->nullable();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('gambar');
            $table->string('gambar_alt')->nullable();
            $table->string('cta_utama_label')->nullable();
            $table->string('cta_utama_url')->nullable();
            $table->string('cta_kedua_label')->nullable();
            $table->string('cta_kedua_url')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->string('status', 20)->default('published')->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel slide hero beranda.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
