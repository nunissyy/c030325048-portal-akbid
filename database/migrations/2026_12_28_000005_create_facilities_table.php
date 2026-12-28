<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel fasilitas kampus.
     */
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('lokasi')->nullable();
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->string('gambar_alt')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->string('status', 20)->default('published')->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel fasilitas kampus.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
