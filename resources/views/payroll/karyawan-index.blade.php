@extends('layouts.app')
@section('title', 'Data Karyawan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Karyawan</h1>
    <p class="text-gray-600">Kelola data karyawan untuk perhitungan gaji.</p>
</div>

@if(session('success'))
<div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
    <ul class="list-disc pl-4">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">Daftar Karyawan</h2>
        <a href="{{ route('payroll.karyawan-create') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg transition">+ Tambah Karyawan</a>
    </div>
    <div class="p-5 overflow-x-auto">
        @if($karyawans->count() > 0)
        <table class="w-full text-sm">
            <thead>
                <tr class="text-gray-500 border-b border-gray-100">
                    <th class="text-left py-2">NIP</th>
                    <th class="text-left py-2">Nama</th>
                    <th class="text-left py-2">Jabatan</th>
                    <th class="text-right py-2">Gaji Pokok</th>
                    <th class="text-right py-2">Tunjangan</th>
                    <th class="text-right py-2">Lembur</th>
                    <th class="text-center py-2">BPJS</th>
                    <th class="text-center py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($karyawans as $k)
                <tr class="border-b border-gray-50">
                    <td class="py-2">{{ $k->nip }}</td>
                    <td class="py-2 font-medium">{{ $k->nama }}</td>
                    <td class="py-2"><span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-xs">{{ $k->jabatan }}</span></td>
                    <td class="py-2 text-right">Rp {{ number_format($k->gaji_pokok, 0, ',', '.') }}</td>
                    <td class="py-2 text-right">Rp {{ number_format($k->tunjangan, 0, ',', '.') }}</td>
                    <td class="py-2 text-right">{{ $k->jam_lembur }} jam</td>
                    <td class="py-2 text-center">{{ $k->ikut_bpjs ? 'Ya' : 'Tidak' }}</td>
                    <td class="py-2 text-center whitespace-nowrap">
                        <a href="{{ route('karyawan.edit', $k) }}" class="text-amber-600 hover:text-amber-700 text-sm mr-2">Edit</a>
                        <form action="{{ route('karyawan.destroy', $k) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="text-gray-500 text-center py-4">Belum ada data karyawan.</p>
        @endif
    </div>
</div>
@endsection
