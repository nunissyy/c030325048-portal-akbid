<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel kegiatan pengabdian masyarakat.
     */
    public function up(): void
    {
        Schema::create('community_services', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 191)->unique();
            $table->string('judul');
            $table->string('kategori')->nullable();
            $table->text('ringkasan');
            $table->longText('deskripsi');
            $table->string('lokasi');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('penanggung_jawab');
            $table->string('mitra')->nullable();
            $table->unsignedInteger('jumlah_peserta')->default(0);
            $table->string('peserta_rincian')->nullable();
            $table->string('gambar')->nullable();
            $table->string('gambar_alt')->nullable();
            $table->text('gambar_keterangan')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamps();

            $table->index(['status', 'tanggal_mulai']);
        });
    }

    /**
     * Menghapus tabel kegiatan pengabdian masyarakat.
     */
    public function down(): void
    {
        Schema::dropIfExists('community_services');
    }
};
