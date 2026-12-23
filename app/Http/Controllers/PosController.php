<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')->where('stock', '>', 0)->orderBy('name')->get();
        return view('pos.index', compact('products'));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'payment_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $transaction = DB::transaction(function () use ($data) {
            $total = 0;
            $prepared = [];

            foreach ($data['items'] as $row) {
                $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                $qty = (int) $row['qty'];
                $subtotal = $product->price * $qty;
                $total += $subtotal;

                $product->decrement('stock', $qty);

                $prepared[] = [
                    'item_type' => Product::class,
                    'item_id' => $product->id,
                    'batch_id' => null,
                    'qty' => $qty,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $payment = (float) $data['payment_amount'];
            $change = max(0, $payment - $total);

            $trx = Transaction::create([
                'invoice_no' => 'GLW-' . now()->format('YmdHis') . '-' . rand(10, 99),
                'total_amount' => $total,
                'payment_amount' => $payment,
                'change_amount' => $change,
            ]);

            foreach ($prepared as $item) {
                $trx->items()->create($item);
            }

            return $trx;
        });

        return redirect()->route('transactions.show', $transaction)->with('success', 'Transaksi berhasil.');
    }
}