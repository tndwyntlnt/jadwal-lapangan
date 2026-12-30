<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class PrakiraanBmkg
{
    private const URL = 'https://www.bmkg.go.id/publik/cuaca/';

    public function ambil(string $kodeWilayah): array
    {
        // BMKG memperbarui data 2 kali sehari, jadi cache 30 menit masih cukup segar.
        return Cache::remember("bmkg.$kodeWilayah", now()->addMinutes(30), function () use ($kodeWilayah) {
            $harian = Http::timeout(10)
                ->get(self::URL.$kodeWilayah)
                ->throw()
                ->json('data.0.cuaca', []);

            // BMKG mengelompokkan prakiraan per hari, digabung jadi satu daftar.
            return collect($harian)->collapse()->all();
        });
    }
}