<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Setting;
use App\Models\StockAdjustment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $threshold = (int) Setting::firstOrCreate(
            ['key' => 'low_stock_threshold'],
            ['value' => '5']
        )->value;

        $totalProducts = Product::count();

        $lowStockCount = Product::where('stock', '<=', $threshold)
            ->count();

        $recentAdjustments = StockAdjustment::with([
            'product',
            'user',
        ])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'threshold',
            'totalProducts',
            'lowStockCount',
            'recentAdjustments'
        ));
    }
}
