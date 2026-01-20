<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $tanggal = $request->tanggal ?? date('Y-m-d');

        $omsetHarian = DB::table('transactions')
            ->whereDate('created_at', $tanggal)
            ->sum('total_price');

        $omsetBulanan = DB::table('transactions')
            ->whereYear('created_at', date('Y', strtotime($tanggal)))
            ->whereMonth('created_at', date('m', strtotime($tanggal)))
            ->sum('total_price');

        $omsetTahunan = DB::table('transactions')
            ->whereYear('created_at', date('Y', strtotime($tanggal)))
            ->sum('total_price');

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

        return view('admin.omset', compact(
            'tanggal',
            'omsetHarian',
            'omsetBulanan',
            'omsetTahunan',
            'produkTerlaris'
        ));
    }
}