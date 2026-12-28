<?php

namespace App\Support;

class Teks
{
    /**
     * Memecah teks menjadi daftar paragraf berdasarkan baris kosong.
     *
     * @return array<int, string>
     */
    public static function paragraf(?string $teks): array
    {
        $teks = trim((string) $teks);

        if ($teks === '') {
            return [];
        }

        $bagian = preg_split('/\R\s*\R/u', $teks) ?: [];

        return array_values(array_filter(
            array_map('trim', $bagian),
            fn (string $paragraf) => $paragraf !== ''
        ));
    }

    /**
     * Memecah teks menjadi daftar baris yang tidak kosong.
     *
     * @return array<int, string>
     */
    public static function baris(?string $teks): array
    {
        $teks = trim((string) $teks);

        if ($teks === '') {
            return [];
        }

        $baris = preg_split('/\R/u', $teks) ?: [];

        return array_values(array_filter(
            array_map('trim', $baris),
            fn (string $item) => $item !== ''
        ));
    }
}
