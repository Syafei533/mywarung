<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<', 10)->count();
        $todaySales = Transaction::whereDate('created_at', Carbon::today())->sum('total');
        $todayTransactions = Transaction::whereDate('created_at', Carbon::today())->count();
        $recentTransactions = Transaction::with('user')->latest()->take(5)->get();
        $products = Product::with('category')->where('stock', '<', 10)->get();

        $totalKaryawan = Karyawan::count();
        $totalGajiKotor = Karyawan::sum(\DB::raw('gaji_pokok + tunjangan'));
        $rataRataGaji = Karyawan::avg(\DB::raw('gaji_pokok + tunjangan'));

        return view('dashboard', compact(
            'totalProducts', 'lowStockProducts', 'todaySales',
            'todayTransactions', 'recentTransactions', 'products',
            'totalKaryawan', 'totalGajiKotor', 'rataRataGaji'
        ));
    }
}
