<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with('jabatanRef')->orderBy('nama')->get();
        return view('payroll.karyawan-index', compact('karyawans'));
    }

    public function create()
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        return view('payroll.karyawan-create', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'        => 'required|string|max:50|unique:karyawans,nip',
            'nama'       => 'required|string|max:255',
            'jabatan_id' => 'required|exists:jabatans,id',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan'  => 'required|numeric|min:0',
            'jam_lembur' => 'required|integer|min:0',
            'tarif_lembur_per_jam' => 'required|numeric|min:0',
            'ikut_bpjs'  => 'required|boolean',
        ]);

        $jabatan = Jabatan::find($validated['jabatan_id']);
        $validated['jabatan'] = $jabatan->nama_jabatan;

        Karyawan::create($validated);

        return redirect()->route('payroll.karyawan')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Karyawan $karyawan)
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        return view('payroll.karyawan-edit', compact('karyawan', 'jabatans'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'nip'        => 'required|string|max:50|unique:karyawans,nip,' . $karyawan->id,
            'nama'       => 'required|string|max:255',
            'jabatan_id' => 'required|exists:jabatans,id',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan'  => 'required|numeric|min:0',
            'jam_lembur' => 'required|integer|min:0',
            'tarif_lembur_per_jam' => 'required|numeric|min:0',
            'ikut_bpjs'  => 'required|boolean',
        ]);

        $jabatan = Jabatan::find($validated['jabatan_id']);
        $validated['jabatan'] = $jabatan->nama_jabatan;

        $karyawan->update($validated);

        return redirect()->route('payroll.karyawan')->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();
        return redirect()->route('payroll.karyawan')->with('success', 'Karyawan berhasil dihapus.');
    }
}
