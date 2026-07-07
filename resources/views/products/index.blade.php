@extends('layouts.app')
@section('title', 'Produk')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Produk</h1>
        <a href="{{ route('products.create') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-medium transition">+ Tambah Produk</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-500 border-b border-gray-200">
                        <th class="text-left py-3 whitespace-nowrap">Nama</th>
                        <th class="text-left py-3 whitespace-nowrap">Kategori</th>
                        <th class="text-left py-3 whitespace-nowrap">Barcode</th>
                        <th class="text-right py-3 whitespace-nowrap">Harga</th>
                        <th class="text-right py-3 whitespace-nowrap">Stok</th>
                        <th class="text-right py-3 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr class="border-b border-gray-50">
                            <td class="py-3 font-medium">{{ $product->name }}</td>
                            <td class="py-3 text-gray-500">{{ $product->category->name }}</td>
                            <td class="py-3 text-gray-500">{{ $product->barcode ?? '-' }}</td>
                            <td class="py-3 text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="py-3 text-right">
                                <span class="{{ $product->stock < 10 ? 'text-red-600 font-medium' : 'text-gray-700' }}">{{ $product->stock }}</span>
                            </td>
                            <td class="py-3 text-right space-x-1">
                                <a href="{{ route('products.stock', $product) }}" class="px-3 py-1.5 text-sm bg-green-100 hover:bg-green-200 text-green-700 rounded-lg transition">Stok</a>
                                <a href="{{ route('products.edit', $product) }}" class="px-3 py-1.5 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition">Edit</a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 text-sm bg-red-100 hover:bg-red-200 text-red-700 rounded-lg transition">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection
