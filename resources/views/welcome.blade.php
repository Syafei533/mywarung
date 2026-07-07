<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyWarung - Warungku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-amber-50 to-orange-100 font-sans antialiased">
    <div class="min-h-screen flex flex-col">
        <nav class="px-6 py-4 flex items-center justify-between">
            <a href="/" class="text-xl font-bold text-amber-600">MyWarung</a>
            <a href="{{ route('login') }}"
                class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg transition">
                Masuk
            </a>
        </nav>

        <div class="flex-1 flex items-center justify-center px-4 py-12">
            <div class="text-center max-w-2xl">
                <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 leading-tight">
                    Kelola Warung <span class="text-amber-600">Lebih Mudah</span>
                </h1>
                <p class="mt-4 text-lg text-gray-600 max-w-lg mx-auto">
                    Sistem kasir dan manajemen stok untuk warung kamu. Cepat, mudah, dan terpercaya.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('login') }}"
                        class="px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-lg transition text-base">
                        Mulai Sekarang
                    </a>
                </div>

                <div class="mt-16 grid grid-cols-1 sm:grid-cols-3 gap-6 text-left">
                    <div class="bg-white/80 backdrop-blur rounded-xl p-5 shadow-sm border border-gray-100">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        </div>
                        <h3 class="font-semibold text-gray-800">Kasir Cepat</h3>
                        <p class="text-sm text-gray-500 mt-1">Transaksi kasir dengan antarmuka sederhana dan responsif.</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur rounded-xl p-5 shadow-sm border border-gray-100">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <h3 class="font-semibold text-gray-800">Manajemen Stok</h3>
                        <p class="text-sm text-gray-500 mt-1">Pantau dan kelola stok produk secara real-time.</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur rounded-xl p-5 shadow-sm border border-gray-100">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="font-semibold text-gray-800">Laporan Penjualan</h3>
                        <p class="text-sm text-gray-500 mt-1">Lihat laporan penjualan harian, mingguan, dan bulanan.</p>
                    </div>
                </div>
            </div>
        </div>

        <footer class="py-4 text-center text-sm text-gray-400">
            &copy; {{ date('Y') }} MyWarung. All rights reserved.
        </footer>
    </div>
</body>
</html>
