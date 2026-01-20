<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class StatisticController extends Controller
{
    public function index()
    {
        // Omset
        $omsetHarian = DB::table('transactions')
            ->whereDate('created_at', today())
            ->sum('total_price');

        $omsetBulanan = DB::table('transactions')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('total_price');

        $omsetTahunan = DB::table('transactions')
            ->whereYear('created_at', date('Y'))
            ->sum('total_price');

        // Produk terlaris
        $produkTerlaris = DB::table('transaction_items')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->select(
                'products.name',
                DB::raw('SUM(transaction_items.qty) as total_terjual')
            )
            ->groupBy('products.name')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('admin.statistics.index', compact(
            'omsetHarian',
            'omsetBulanan',
            'omsetTahunan',
            'produkTerlaris'
        ));
    }
}