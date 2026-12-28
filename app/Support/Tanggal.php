<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class Tanggal
{
    /**
     * @var array<int, string>
     */
    private const BULAN_RINGKAS = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * @var array<int, string>
     */
    private const BULAN_PANJANG = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * Format tanggal ringkas Indonesia, misalnya 18 Des 2026.
     */
    public static function ringkas(CarbonInterface|string|null $tanggal): string
    {
        $carbon = self::keCarbon($tanggal);

        if (! $carbon) {
            return '-';
        }

        return $carbon->format('d').' '.self::BULAN_RINGKAS[$carbon->month].' '.$carbon->year;
    }

    /**
     * Format tanggal panjang Indonesia, misalnya 18 Desember 2026.
     */
    public static function panjang(CarbonInterface|string|null $tanggal): string
    {
        $carbon = self::keCarbon($tanggal);

        if (! $carbon) {
            return '-';
        }

        return $carbon->format('d').' '.self::BULAN_PANJANG[$carbon->month].' '.$carbon->year;
    }

    private static function keCarbon(CarbonInterface|string|null $tanggal): ?CarbonInterface
    {
        if ($tanggal instanceof CarbonInterface) {
            return $tanggal;
        }

        if (blank($tanggal)) {
            return null;
        }

        return Carbon::parse($tanggal);
    }
}
