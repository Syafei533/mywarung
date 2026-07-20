<?php

namespace App\Services;

use App\Models\Karyawan;
use App\Models\SlipGaji;

class PayrollService
{
    private const AMBANG_PTKP_SEDERHANA = 5_000_000;
    private const TARIF_PPH21_SEDERHANA = 0.05;
    private const TARIF_BPJS = 0.01;

    public function hitung(Karyawan $karyawan, string $periode): SlipGaji
    {
        $gajiPokokDanTunjangan = $karyawan->gaji_pokok + $karyawan->tunjangan;
        $upahLembur = $karyawan->jam_lembur * $karyawan->tarif_lembur_per_jam;
        $gajiBruto = $gajiPokokDanTunjangan + $upahLembur;

        $potonganBpjs = $karyawan->ikut_bpjs
            ? $gajiPokokDanTunjangan * self::TARIF_BPJS
            : 0;

        $potonganPph21 = $this->hitungPph21Sederhana($gajiBruto);
        $gajiBersih = $gajiBruto - $potonganBpjs - $potonganPph21;

        return SlipGaji::updateOrCreate(
            ['karyawan_id' => $karyawan->id, 'periode' => $periode],
            [
                'gaji_bruto' => $gajiBruto,
                'potongan_bpjs' => $potonganBpjs,
                'potongan_pph21' => $potonganPph21,
                'gaji_bersih' => $gajiBersih,
            ]
        );
    }

    private function hitungPph21Sederhana(float $gajiBruto): float
    {
        if ($gajiBruto <= self::AMBANG_PTKP_SEDERHANA) {
            return 0;
        }
        return ($gajiBruto - self::AMBANG_PTKP_SEDERHANA) * self::TARIF_PPH21_SEDERHANA;
    }

    public function hitungBatch(string $periode): \Illuminate\Support\Collection
    {
        return Karyawan::all()->map(
            fn (Karyawan $karyawan) => $this->hitung($karyawan, $periode)
        );
    }
}
