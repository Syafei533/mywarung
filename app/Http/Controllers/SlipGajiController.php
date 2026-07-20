<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\SlipGaji;
use Barryvdh\DomPDF\Facade\Pdf;

class SlipGajiController extends Controller
{
    public function cetakPdf(Karyawan $karyawan, string $periode)
    {
        $slip = SlipGaji::where('karyawan_id', $karyawan->id)
            ->where('periode', $periode)
            ->firstOrFail();

        $gajiPokokTunjangan = $karyawan->gaji_pokok + $karyawan->tunjangan;
        $upahLembur = $karyawan->jam_lembur * $karyawan->tarif_lembur_per_jam;

        $data = [
            'karyawan' => $karyawan,
            'slip' => $slip,
            'gaji_pokok_tunjangan' => $gajiPokokTunjangan,
            'upah_lembur' => $upahLembur,
        ];

        $pdf = Pdf::loadView('slip.pdf', $data)
            ->setPaper('a5', 'portrait');

        return $pdf->download("slip-gaji-{$karyawan->nip}-{$periode}.pdf");
    }
}
