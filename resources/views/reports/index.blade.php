@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Laporan Penjualan</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 sm:items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                <select name="period" class="px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition" onchange="this.form.submit()">
                    <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="yesterday" {{ $period == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                    <option value="week" {{ $period == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Tahun Ini</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari</label>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}"
                    class="px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai</label>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}"
                    class="px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition">
            </div>
            <button type="submit" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-medium transition">Tampilkan</button>
        </form>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="text-sm text-gray-500">Total Penjualan</div>
            <div class="text-3xl font-bold text-green-600 mt-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="text-sm text-gray-500">Jumlah Transaksi</div>
            <div class="text-3xl font-bold text-gray-800 mt-1">{{ $transactionCount }}</div>
        </div>
    </div>

    @if ($topProducts->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mt-6">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">Produk Terlaris</h2>
            </div>
            <div class="p-5 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-200">
                            <th class="text-left py-3 whitespace-nowrap">Produk</th>
                            <th class="text-right py-3 whitespace-nowrap">Terjual</th>
                            <th class="text-right py-3 whitespace-nowrap">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($topProducts as $product)
                            <tr class="border-b border-gray-50">
                                <td class="py-3">{{ $product->name }}</td>
                                <td class="py-3 text-right font-medium">{{ $product->total_sold }}</td>
                                <td class="py-3 text-right">Rp {{ number_format($product->price * $product->total_sold, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Daftar Transaksi</h2>
        </div>
        <div class="p-5 overflow-x-auto">
            @if ($transactions->count() > 0)
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-200">
                            <th class="text-left py-3 whitespace-nowrap">Invoice</th>
                            <th class="text-left py-3 whitespace-nowrap">Kasir</th>
                            <th class="text-center py-3 whitespace-nowrap">Metode</th>
                            <th class="text-right py-3 whitespace-nowrap">Total</th>
                            <th class="text-right py-3 whitespace-nowrap">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $t)
                            <tr class="border-b border-gray-50">
                                <td class="py-3 font-medium">{{ $t->invoice_number }}</td>
                                <td class="py-3 text-gray-500">{{ $t->user->name }}</td>
                                <td class="py-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $t->payment_method === 'qris' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $t->payment_method === 'qris' ? 'QRIS' : 'Tunai' }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="py-3 text-right text-gray-500">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 text-center py-4">Tidak ada transaksi pada periode ini.</p>
            @endif
        </div>
    </div>
@endsection
