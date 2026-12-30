<?php

namespace Tests\Unit;

use App\Services\FilterSlot;
use PHPUnit\Framework\TestCase;

class FilterSlotTest extends TestCase
{
    private function slot(string $waktu, int $kode = 1): array
    {
        return ['local_datetime' => $waktu, 'weather' => $kode];
    }

    private function jamLolos(array $prakiraan, string $sekarang = '2026-12-30 00:00:00'): array
    {
        $hasil = (new FilterSlot)->filter($prakiraan, '2026-12-31', $sekarang);

        return array_column($hasil, 'local_datetime');
    }

    public function test_hanya_cuaca_baik_yang_lolos(): void
    {
        $hasil = $this->jamLolos([
            $this->slot('2026-12-31 07:00:00', 3),
            $this->slot('2026-12-31 10:00:00', 4),
            $this->slot('2026-12-31 13:00:00', 61),
        ]);

        $this->assertSame(['2026-12-31 07:00:00'], $hasil);
    }

    public function test_hanya_jam_kerja_termasuk_batasnya(): void
    {
        $hasil = $this->jamLolos([
            $this->slot('2026-12-31 04:00:00'),
            $this->slot('2026-12-31 07:00:00'),
            $this->slot('2026-12-31 17:00:00'),
            $this->slot('2026-12-31 19:00:00'),
        ]);

        $this->assertSame(['2026-12-31 07:00:00', '2026-12-31 17:00:00'], $hasil);
    }

    public function test_hanya_tanggal_yang_dipilih(): void
    {
        $hasil = $this->jamLolos([
            $this->slot('2026-12-30 10:00:00'),
            $this->slot('2026-12-31 10:00:00'),
        ]);

        $this->assertSame(['2026-12-31 10:00:00'], $hasil);
    }

    public function test_slot_yang_sudah_lewat_dibuang(): void
    {
        $hasil = $this->jamLolos([
            $this->slot('2026-12-31 07:00:00'),
            $this->slot('2026-12-31 13:00:00'),
        ], '2026-12-31 09:00:00');

        $this->assertSame(['2026-12-31 13:00:00'], $hasil);
    }
}