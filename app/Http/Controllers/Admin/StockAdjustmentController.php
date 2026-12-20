<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function index(Product $product): View
    {
        $adjustments = $product->stockAdjustments()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('admin.inventory.adjustments', compact(
            'product',
            'adjustments'
        ));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'not_in:0'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated, $product, $request) {
            $lockedProduct = Product::query()
                ->lockForUpdate()
                ->findOrFail($product->id);

            $newStock = $lockedProduct->stock + (int) $validated['quantity'];

            if ($newStock < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'The adjustment cannot make stock negative.',
                ]);
            }

            $previousStock = $lockedProduct->stock;

            $lockedProduct->update([
                'stock' => $newStock,
            ]);

            StockAdjustment::create([
                'product_id' => $lockedProduct->id,
                'user_id' => $request->user()->id,
                'quantity' => (int) $validated['quantity'],
                'previous_stock' => $previousStock,
                'new_stock' => $newStock,
                'reason' => $validated['reason'],
            ]);
        });

        return back()->with('success', 'Stock adjusted successfully.');
    }
}
