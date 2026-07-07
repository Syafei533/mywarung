@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Transaksi</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-500 border-b border-gray-200">
                        <th class="text-left py-3 whitespace-nowrap">Invoice</th>
                        <th class="text-left py-3 whitespace-nowrap">Kasir</th>
                        <th class="text-center py-3 whitespace-nowrap">Metode</th>
                        <th class="text-right py-3 whitespace-nowrap">Total</th>
                        <th class="text-right py-3 whitespace-nowrap">Bayar</th>
                        <th class="text-right py-3 whitespace-nowrap">Kembali</th>
                        <th class="text-right py-3 whitespace-nowrap">Waktu</th>
                        <th class="text-right py-3 whitespace-nowrap">Aksi</th>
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
                            <td class="py-3 text-right">Rp {{ number_format($t->paid_amount, 0, ',', '.') }}</td>
                            <td class="py-3 text-right">Rp {{ number_format($t->change_amount, 0, ',', '.') }}</td>
                            <td class="py-3 text-right text-gray-500">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 text-right">
                                <a href="{{ route('transactions.show', $t) }}" class="px-3 py-1.5 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
@endsection
