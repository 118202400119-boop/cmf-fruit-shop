<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('shop.index', compact('products'));
    }

    public function buy(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        if ($request->qty > $product->stock) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'total_price' => $product->price * $request->qty,
        ]);

        TransactionItem::create([
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'qty' => $request->qty,
            'price' => $product->price,
        ]);

        $product->stock -= $request->qty;
        $product->save();

        return back()->with('success', 'Pembelian berhasil');
    }
}