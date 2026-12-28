<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel testimoni.
     */
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->text('kutipan');
            $table->string('nama');
            $table->string('peran');
            $table->string('inisial', 5)->nullable();
            $table->string('warna', 20)->default('primary');
            $table->string('foto')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->string('status', 20)->default('published')->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel testimoni.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
