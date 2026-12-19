<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class InventoryController extends Controller
{
    public function lowStock(): View
    {
        $setting = Setting::firstOrCreate(
            ['key' => 'low_stock_threshold'],
            ['value' => '5']
        );

        $threshold = (int) $setting->value;

        $products = Product::with('category')
            ->where('stock', '<=', $threshold)
            ->orderBy('stock')
            ->paginate(15);

        return view('admin.inventory.index', compact(
            'products',
            'threshold'
        ));
    }

    public function updateThreshold(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'threshold' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);

        Setting::updateOrCreate(
            ['key' => 'low_stock_threshold'],
            ['value' => (string) $validated['threshold']]
        );

        return redirect()
            ->route('admin.inventory.low-stock')
            ->with('success', 'Low-stock threshold updated successfully.');
    }
}
