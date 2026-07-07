@extends('layouts.app')
@section('title', 'Stok ' . $product->name)

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Atur Stok</h1>
        <p class="text-gray-600">{{ $product->name }} — Stok saat ini: <strong>{{ $product->stock }}</strong></p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 max-w-lg">
        <form method="POST" action="{{ route('products.stock.update', $product) }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                <select name="type" required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition">
                    <option value="in">Tambah Stok (Masuk)</option>
                    <option value="out">Kurangi Stok (Keluar)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                <input type="number" name="quantity" required min="1"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition">
                @error('quantity') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                <input type="text" name="note" placeholder="Misal: Restock dari supplier"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-medium transition">Simpan</button>
                <a href="{{ route('products.index') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition">Kembali</a>
            </div>
        </form>
    </div>

    <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Riwayat Stok</h2>
        </div>
        <div class="p-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-500 border-b border-gray-100">
                        <th class="text-left py-2 whitespace-nowrap">Tipe</th>
                        <th class="text-right py-2 whitespace-nowrap">Jumlah</th>
                        <th class="text-left py-2 whitespace-nowrap">Catatan</th>
                        <th class="text-left py-2 whitespace-nowrap">User</th>
                        <th class="text-right py-2 whitespace-nowrap">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($product->stockMovements()->with('user')->latest()->get() as $movement)
                        <tr class="border-b border-gray-50">
                            <td class="py-2">
                                <span class="px-2 py-0.5 rounded text-xs {{ $movement->type === 'in' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td class="py-2 text-right font-medium">{{ $movement->quantity }}</td>
                            <td class="py-2 text-gray-500">{{ $movement->note ?? '-' }}</td>
                            <td class="py-2 text-gray-500">{{ $movement->user->name }}</td>
                            <td class="py-2 text-right text-gray-500">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-gray-500">Belum ada riwayat stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
