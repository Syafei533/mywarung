<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class PayrollController extends Controller
{
    public function __construct(private PayrollService $payrollService)
    {
    }

    public function proses(Request $request, Karyawan $karyawan): JsonResponse
    {
        $validated = $request->validate([
            'periode' => ['required', 'date_format:Y-m'],
        ]);

        $slip = $this->payrollService->hitung($karyawan, $validated['periode']);

        return response()->json($slip);
    }

    public function prosesBatch(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'periode' => ['required', 'date_format:Y-m'],
        ]);

        $hasil = $this->payrollService->hitungBatch($validated['periode']);

        return response()->json($hasil);
    }

    public function rekap(): JsonResponse
    {
        $data = Cache::remember('rekap_per_jabatan', 60, fn () => Karyawan::rekapPerJabatan());

        return response()->json($data)->header('Cache-Control', 'public, max-age=30');
    }

    public function index(): JsonResponse
    {
        return response()->json(Karyawan::all());
    }

    public function dashboard(): JsonResponse
    {
        $stats = Cache::remember('dashboard_stats', 60, function () {
            $agg = Karyawan::selectRaw('
                COUNT(*) AS jumlah,
                COALESCE(SUM(gaji_pokok + tunjangan), 0) AS total_kotor,
                COALESCE(AVG(gaji_pokok + tunjangan), 0) AS rata_rata
            ')->first();

            return [
                'jumlah_karyawan' => (int) $agg->jumlah,
                'total_gaji_kotor' => (float) $agg->total_kotor,
                'rata_rata' => (float) $agg->rata_rata,
            ];
        });

        $karyawan = Karyawan::all();

        return response()->json([
            'jumlah_karyawan' => $stats['jumlah_karyawan'],
            'total_gaji_kotor' => $stats['total_gaji_kotor'],
            'rata_rata' => $stats['rata_rata'],
            'karyawan' => $karyawan->values(),
        ])->header('Cache-Control', 'public, max-age=30');
    }
}
