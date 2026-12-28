<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slug
{
    /**
     * Membuat slug unik berdasarkan teks sumber.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function unik(string $modelClass, string $sumber, ?int $abaikanId = null, string $kolom = 'slug'): string
    {
        $dasar = Str::slug($sumber);

        if ($dasar === '') {
            $dasar = 'konten';
        }

        $slug = $dasar;
        $nomor = 1;

        while (self::sudahDipakai($modelClass, $slug, $abaikanId, $kolom)) {
            $nomor++;
            $slug = $dasar.'-'.$nomor;
        }

        return $slug;
    }

    /**
     * Menentukan slug dari input pengguna atau membuat otomatis bila kosong.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function pilih(string $modelClass, ?string $input, string $sumber, ?int $abaikanId = null): string
    {
        $slugInput = Str::slug((string) $input);

        if ($slugInput === '') {
            return self::unik($modelClass, $sumber, $abaikanId);
        }

        if (! self::sudahDipakai($modelClass, $slugInput, $abaikanId)) {
            return $slugInput;
        }

        return self::unik($modelClass, $slugInput, $abaikanId);
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    private static function sudahDipakai(string $modelClass, string $slug, ?int $abaikanId, string $kolom = 'slug'): bool
    {
        return $modelClass::query()
            ->where($kolom, $slug)
            ->when($abaikanId !== null, fn ($query) => $query->whereKeyNot($abaikanId))
            ->exists();
    }
}
