<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel berita dan pengumuman.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tipe', 20)->default('berita')->index();
            $table->string('slug', 191)->unique();
            $table->string('judul');
            $table->string('kategori')->nullable();
            $table->text('ringkasan');
            $table->longText('isi');
            $table->string('gambar')->nullable();
            $table->string('gambar_alt')->nullable();
            $table->text('gambar_keterangan')->nullable();
            $table->text('kutipan_teks')->nullable();
            $table->string('kutipan_sumber')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['tipe', 'status']);
        });
    }

    /**
     * Menghapus tabel berita dan pengumuman.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
