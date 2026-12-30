<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PrakiraanBmkg
{
    private const URL = 'https://www.bmkg.go.id/publik/cuaca/';

    public function ambil(string $kodeWilayah): array
    {
        $harian = Http::timeout(10)
            ->get(self::URL.$kodeWilayah)
            ->throw()
            ->json('data.0.cuaca', []);

        // BMKG mengelompokkan prakiraan per hari, digabung jadi satu daftar.
        return collect($harian)->collapse()->all();
    }
}