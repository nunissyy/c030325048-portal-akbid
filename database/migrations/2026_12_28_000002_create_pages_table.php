<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel halaman statis (profil, sambutan, visi-misi).
     */
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 191)->unique();
            $table->string('judul');
            $table->string('subjudul')->nullable();
            $table->longText('isi');
            $table->string('gambar')->nullable();
            $table->string('gambar_alt')->nullable();
            $table->string('status', 20)->default('published')->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel halaman statis.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
