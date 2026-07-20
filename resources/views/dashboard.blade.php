@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 lg:gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="text-sm text-gray-500">Total Produk</div>
            <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalProducts }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="text-sm text-gray-500">Produk Stok Menipis</div>
            <div class="text-2xl font-bold text-red-600 mt-1">{{ $lowStockProducts }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="text-sm text-gray-500">Penjualan Hari Ini</div>
            <div class="text-2xl font-bold text-green-600 mt-1">Rp {{ number_format($todaySales, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="text-sm text-gray-500">Transaksi Hari Ini</div>
            <div class="text-2xl font-bold text-gray-800 mt-1">{{ $todayTransactions }}</div>
        </div>
    </div>

    @if (auth()->user()->isAdmin())
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 lg:gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="text-sm text-gray-500">Total Karyawan</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $totalKaryawan }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="text-sm text-gray-500">Total Gaji Kotor</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">Rp {{ number_format($totalGajiKotor, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="text-sm text-gray-500">Rata-Rata Gaji</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">Rp {{ number_format($rataRataGaji ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
    @endif

    @if ($products->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">Stok Menipis</h2>
            </div>
            <div class="p-5 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-100">
                            <th class="text-left py-2 whitespace-nowrap">Produk</th>
                            <th class="text-left py-2 whitespace-nowrap">Kategori</th>
                            <th class="text-right py-2 whitespace-nowrap">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr class="border-b border-gray-50">
                                <td class="py-2 whitespace-nowrap">{{ $product->name }}</td>
                                <td class="py-2 text-gray-500 whitespace-nowrap">{{ $product->category->name }}</td>
                                <td class="py-2 text-right font-medium text-red-600 whitespace-nowrap">{{ $product->stock }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Transaksi Terbaru</h2>
        </div>
        <div class="p-5 overflow-x-auto">
            @if ($recentTransactions->count() > 0)
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-100">
                        <th class="text-left py-2 whitespace-nowrap">Invoice</th>
                        <th class="text-left py-2 whitespace-nowrap">Kasir</th>
                        <th class="text-center py-2 whitespace-nowrap">Metode</th>
                        <th class="text-right py-2 whitespace-nowrap">Total</th>
                        <th class="text-right py-2 whitespace-nowrap">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentTransactions as $t)
                            <tr class="border-b border-gray-50">
                                <td class="py-2 font-medium whitespace-nowrap">{{ $t->invoice_number }}</td>
                                <td class="py-2 text-gray-500 whitespace-nowrap">{{ $t->user->name }}</td>
                                <td class="py-2 text-center whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $t->payment_method === 'qris' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $t->payment_method === 'qris' ? 'QRIS' : 'Tunai' }}
                                    </span>
                                </td>
                                <td class="py-2 text-right whitespace-nowrap">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="py-2 text-right text-gray-500 whitespace-nowrap">{{ $t->created_at->format('H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada transaksi hari ini.</p>
            @endif
        </div>
    </div>
@endsection
