<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel tautan sistem informasi.
     */
    public function up(): void
    {
        Schema::create('site_links', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('url')->nullable();
            $table->string('kategori')->nullable();
            $table->string('ikon')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->string('status', 20)->default('published')->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel tautan sistem informasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_links');
    }
};
