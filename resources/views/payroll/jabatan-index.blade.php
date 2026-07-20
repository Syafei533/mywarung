@extends('layouts.app')
@section('title', 'Data Jabatan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Jabatan</h1>
    <p class="text-gray-600">Kelola jabatan dan standar gaji pokok/tunjangan default.</p>
</div>

@if(session('success'))
<div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">Daftar Jabatan</h2>
        <a href="{{ route('jabatan.create') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg transition">+ Tambah Jabatan</a>
    </div>
    <div class="p-5 overflow-x-auto">
        @if($jabatans->count() > 0)
        <table class="w-full text-sm">
            <thead>
                <tr class="text-gray-500 border-b border-gray-100">
                    <th class="text-left py-2">Jabatan</th>
                    <th class="text-right py-2">Gaji Pokok Default</th>
                    <th class="text-right py-2">Tunjangan Default</th>
                    <th class="text-right py-2">Jumlah Karyawan</th>
                    <th class="text-center py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jabatans as $j)
                <tr class="border-b border-gray-50">
                    <td class="py-2 font-medium">{{ $j->nama_jabatan }}</td>
                    <td class="py-2 text-right">Rp {{ number_format($j->gaji_pokok_default, 0, ',', '.') }}</td>
                    <td class="py-2 text-right">Rp {{ number_format($j->tunjangan_default, 0, ',', '.') }}</td>
                    <td class="py-2 text-right">{{ $j->karyawans_count }}</td>
                    <td class="py-2 text-center whitespace-nowrap">
                        <a href="{{ route('jabatan.edit', $j) }}" class="text-amber-600 hover:text-amber-700 text-sm mr-2">Edit</a>
                        <form action="{{ route('jabatan.destroy', $j) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="text-gray-500 text-center py-4">Belum ada data jabatan.</p>
        @endif
    </div>
</div>
@endsection
