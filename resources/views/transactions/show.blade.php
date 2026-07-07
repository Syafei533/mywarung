@extends('layouts.app')
@section('title', 'Detail Transaksi')

@section('content')
    <div class="mb-6">
        <a href="{{ route('transactions.index') }}" class="text-amber-600 hover:text-amber-700 text-sm">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-1">Detail Transaksi</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6">
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-500 border-b border-gray-200">
                        <th class="text-left py-3 whitespace-nowrap">Produk</th>
                        <th class="text-center py-3 whitespace-nowrap">Qty</th>
                        <th class="text-right py-3 whitespace-nowrap">Harga</th>
                        <th class="text-right py-3 whitespace-nowrap">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->items as $item)
                        <tr class="border-b border-gray-50">
                            <td class="py-3">{{ $item->product->name }}</td>
                            <td class="py-3 text-center">{{ $item->quantity }}</td>
                            <td class="py-3 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="py-3 text-right font-medium">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-3 h-fit">
            <div class="text-sm text-gray-500">Invoice: <span class="text-gray-800 font-medium">{{ $transaction->invoice_number }}</span></div>
            <div class="text-sm text-gray-500">Kasir: <span class="text-gray-800 font-medium">{{ $transaction->user->name }}</span></div>
            <div class="text-sm text-gray-500">Waktu: <span class="text-gray-800 font-medium">{{ $transaction->created_at->format('d/m/Y H:i') }}</span></div>
            <div class="text-sm text-gray-500">Pembayaran:
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $transaction->payment_method === 'qris' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                    @if ($transaction->payment_method === 'qris')
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    @else
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    @endif
                    {{ $transaction->payment_method === 'qris' ? 'QRIS' : 'Tunai' }}
                </span>
            </div>
            <hr class="border-gray-100">
            <div class="flex justify-between text-lg font-bold">
                <span>Total</span>
                <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span>Bayar</span>
                <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span>Kembali</span>
                <span class="text-green-600">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
@endsection
