<?php

namespace Tests\Unit;

use App\Models\Karyawan;
use App\Services\PayrollService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Unit kompetensi: J.620100.033.02 (Melaksanakan pengujian unit program)
 *
 * Catatan: karena PayrollService menyentuh Eloquent (updateOrCreate),
 * ini secara teknis butuh DB in-memory (sqlite :memory:), tapi tetap
 * disebut "unit test" karena hanya menguji satu class/fungsi terisolasi,
 * bukan alur end-to-end lintas layer seperti di Feature test.
 */
class PayrollServiceTest extends TestCase
{
    use RefreshDatabase;

    private PayrollService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PayrollService();
    }

    public function test_gaji_bersih_dihitung_dengan_benar_di_atas_ambang(): void
    {
        $karyawan = Karyawan::factory()->create([
            'gaji_pokok' => 6_000_000,
            'tunjangan' => 500_000,
            'jam_lembur' => 0,
            'tarif_lembur_per_jam' => 0,
            'ikut_bpjs' => true,
        ]);

        $slip = $this->service->hitung($karyawan, '2026-07');

        // bruto = 6.500.000
        // bpjs  = 1% * 6.500.000 = 65.000
        // pph21 = 5% * (6.500.000 - 5.000.000) = 75.000
        // bersih = 6.500.000 - 65.000 - 75.000 = 6.360.000
        $this->assertEquals(6_360_000, (float) $slip->gaji_bersih);
    }

    public function test_gaji_di_bawah_ambang_tidak_kena_pajak(): void
    {
        $karyawan = Karyawan::factory()->create([
            'gaji_pokok' => 4_000_000,
            'tunjangan' => 0,
            'jam_lembur' => 0,
            'tarif_lembur_per_jam' => 0,
            'ikut_bpjs' => false,
        ]);

        $slip = $this->service->hitung($karyawan, '2026-07');

        $this->assertEquals(0, (float) $slip->potongan_pph21);
        $this->assertEquals(4_000_000, (float) $slip->gaji_bersih);
    }

    public function test_lembur_tidak_dipotong_bpjs(): void
    {
        $karyawan = Karyawan::factory()->create([
            'gaji_pokok' => 3_000_000,
            'tunjangan' => 0,
            'jam_lembur' => 10,
            'tarif_lembur_per_jam' => 50_000,
            'ikut_bpjs' => true,
        ]);

        $slip = $this->service->hitung($karyawan, '2026-07');

        // bpjs hanya dari gaji_pokok+tunjangan = 3.000.000 * 1% = 30.000
        $this->assertEquals(30_000, (float) $slip->potongan_bpjs);
    }
}
