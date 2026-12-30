<?php

namespace App\Services;

class FilterSlot
{
    // 0-1 cerah, 2 cerah berawan, 3 berawan.
    private const KODE_CUACA_BAIK = [0, 1, 2, 3];

    private const JAM_MULAI = '07:00';

    private const JAM_SELESAI = '17:00';

    public function filter(array $prakiraan, string $tanggal, string $sekarang): array
    {
        $cocok = array_filter($prakiraan, function (array $slot) use ($tanggal, $sekarang) {
            $waktu = $slot['local_datetime'];
            $jam = substr($waktu, 11, 5);

            return str_starts_with($waktu, $tanggal)
                && $waktu > $sekarang
                && $jam >= self::JAM_MULAI
                && $jam <= self::JAM_SELESAI
                && in_array($slot['weather'], self::KODE_CUACA_BAIK, true);
        });

        return array_values($cocok);
    }
}