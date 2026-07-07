<?php

namespace App\Http\Controllers;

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

        return view('dashboard', compact(
            'totalProducts', 'lowStockProducts', 'todaySales',
            'todayTransactions', 'recentTransactions', 'products'
        ));
    }
}
