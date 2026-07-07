<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::with('products')->get();
        $products = Product::with('category')->where('stock', '>', 0)->get();
        return view('pos.index', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'items' => json_decode($request->items, true),
        ]);

        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,qris',
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|max:255',
        ]);

        $total = 0;
        $items = [];

        foreach ($data['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            if ($product->stock < $item['quantity']) {
                return back()->with('error', "Stok {$product->name} tidak mencukupi.")->withInput();
            }
            $subtotal = $product->price * $item['quantity'];
            $total += $subtotal;
            $items[] = [
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
            ];
        }

        $paymentMethod = $data['payment_method'];
        $paidAmount = $data['paid_amount'];

        if ($paymentMethod === 'qris') {
            $paidAmount = $total;
        }

        $changeAmount = $paidAmount - $total;

        if ($changeAmount < 0) {
            return back()->with('error', 'Uang pembayaran kurang.')->withInput();
        }

        $transaction = DB::transaction(function () use ($items, $total, $paidAmount, $changeAmount, $data, $paymentMethod) {
            $invoice = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            $transaction = Transaction::create([
                'invoice_number' => $invoice,
                'user_id' => Auth::id(),
                'total' => $total,
                'payment_method' => $paymentMethod,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);

                StockMovement::create([
                    'product_id' => $item['product_id'],
                    'user_id' => Auth::id(),
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'note' => 'Transaksi ' . $invoice,
                ]);
            }

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil!');
    }
}
