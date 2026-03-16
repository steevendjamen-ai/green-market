<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        // 1. Produits les plus vendus (Top 5)
        $topProducts = Sale::select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->with('product')
            ->get();

        // 2. Chiffre d'affaires total
        $totalRevenue = Sale::sum('total_price');

        // 3. Ventes par jour (pour le graphique)
        $salesData = Sale::select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('SUM(total_price) as daily_revenue')
            )
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->take(7)
            ->get();

        return view('analytics.index', compact('topProducts', 'totalRevenue', 'salesData'));
    }
}