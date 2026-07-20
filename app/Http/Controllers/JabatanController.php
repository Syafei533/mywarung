<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatans = Jabatan::withCount('karyawans')->orderBy('nama_jabatan')->get();
        return view('payroll.jabatan-index', compact('jabatans'));
    }

    public function create()
    {
        return view('payroll.jabatan-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jabatan'      => 'required|string|max:255|unique:jabatans,nama_jabatan',
            'gaji_pokok_default' => 'required|numeric|min:0',
            'tunjangan_default'  => 'required|numeric|min:0',
        ]);

        Jabatan::create($validated);

        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('payroll.jabatan-edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $validated = $request->validate([
            'nama_jabatan'      => 'required|string|max:255|unique:jabatans,nama_jabatan,' . $jabatan->id,
            'gaji_pokok_default' => 'required|numeric|min:0',
            'tunjangan_default'  => 'required|numeric|min:0',
        ]);

        $oldName = $jabatan->nama_jabatan;
        $newName = $validated['nama_jabatan'];

        $jabatan->update($validated);

        if ($oldName !== $newName) {
            $jabatan->karyawans()->update(['jabatan' => $newName]);
        }

        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        if ($jabatan->karyawans()->count() > 0) {
            return redirect()->route('jabatan.index')
                ->with('error', 'Jabatan tidak bisa dihapus karena masih ada karyawan dengan jabatan ini.');
        }

        $jabatan->delete();
        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil dihapus.');
    }
}
