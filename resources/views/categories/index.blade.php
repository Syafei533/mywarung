@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kategori</h1>
        <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-medium transition">+ Tambah Kategori</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-500 border-b border-gray-200">
                        <th class="text-left py-3 whitespace-nowrap">Nama</th>
                        <th class="text-left py-3 whitespace-nowrap">Deskripsi</th>
                        <th class="text-center py-3 whitespace-nowrap">Jumlah Produk</th>
                        <th class="text-right py-3 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr class="border-b border-gray-50">
                            <td class="py-3 font-medium">{{ $category->name }}</td>
                            <td class="py-3 text-gray-500">{{ $category->description ?? '-' }}</td>
                            <td class="py-3 text-center">{{ $category->products_count }}</td>
                            <td class="py-3 text-right space-x-1">
                                <a href="{{ route('categories.edit', $category) }}" class="px-3 py-1.5 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition">Edit</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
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
        {{ $categories->links() }}
    </div>
@endsection
