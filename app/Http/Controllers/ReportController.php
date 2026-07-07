<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'today');
        $startDate = match ($period) {
            'today' => Carbon::today(),
            'yesterday' => Carbon::yesterday(),
            'week' => Carbon::now()->startOfWeek(),
            'month' => Carbon::now()->startOfMonth(),
            'year' => Carbon::now()->startOfYear(),
            'custom' => $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::today(),
            default => Carbon::today(),
        };

        $endDate = match ($period) {
            'today' => Carbon::today()->endOfDay(),
            'yesterday' => Carbon::yesterday()->endOfDay(),
            'week' => Carbon::now()->endOfWeek(),
            'month' => Carbon::now()->endOfMonth(),
            'year' => Carbon::now()->endOfYear(),
            'custom' => $request->get('end_date') ? Carbon::parse($request->get('end_date'))->endOfDay() : Carbon::today()->endOfDay(),
            default => Carbon::today()->endOfDay(),
        };

        $query = Transaction::whereBetween('created_at', [$startDate, $endDate]);

        $totalSales = (clone $query)->sum('total');
        $transactionCount = (clone $query)->count();
        $transactions = (clone $query)->with('user', 'items.product')->latest()->get();

        $topProducts = Product::select('products.*')
            ->selectRaw('SUM(transaction_items.quantity) as total_sold')
            ->join('transaction_items', 'products.id', '=', 'transaction_items.product_id')
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->whereBetween('transactions.created_at', [$startDate, $endDate])
            ->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        return view('reports.index', compact(
            'period', 'startDate', 'endDate',
            'totalSales', 'transactionCount', 'transactions',
            'topProducts'
        ));
    }
}
