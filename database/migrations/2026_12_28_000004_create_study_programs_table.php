<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel program studi.
     */
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 191)->unique();
            $table->string('nama');
            $table->string('jenjang', 20)->nullable();
            $table->string('gelar');
            $table->string('masa_studi');
            $table->string('akreditasi');
            $table->string('sk')->nullable();
            $table->longText('deskripsi');
            $table->json('keunggulan')->nullable();
            $table->json('kompetensi')->nullable();
            $table->json('prospek')->nullable();
            $table->text('catatan_pmb')->nullable();
            $table->string('gambar')->nullable();
            $table->string('status', 20)->default('published')->index();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel program studi.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
