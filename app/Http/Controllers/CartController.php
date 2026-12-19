<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = Cart::firstOrCreate([
            'user_id' => request()->user()->id,
        ]);

        $cart->load('items.product');

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $quantity = $request->integer('quantity', 1);

        if ($quantity < 1) {
            return back()->with('error', 'Invalid quantity.');
        }

        if (!$product->is_active) {
            return back()->with('error', 'This product is unavailable.');
        }

        if ($product->stock < $quantity) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        $item = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $newQuantity = $item->quantity + $quantity;

            if ($newQuantity > $product->stock) {
                return back()->with('error', 'Not enough stock available.');
            }

            $item->update([
                'quantity' => $newQuantity,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return back()->with('success', 'Product added to cart.');
    }

    public function update(Request $request, int $item): RedirectResponse
    {
        $quantity = $request->integer('quantity');

        $cart = Cart::where('user_id', $request->user()->id)->firstOrFail();

        $cartItem = $cart->items()
            ->with('product')
            ->findOrFail($item);

        if (!$cartItem->product->is_active) {
            return back()->with('error', 'This product is unavailable.');
        }
            
        if ($quantity < 1 || $quantity > $cartItem->product->stock) {
            return back()->with('error', 'Invalid quantity.');
        }

        $cartItem->update([
            'quantity' => $quantity,
        ]);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, int $item): RedirectResponse
    {
        $cart = Cart::where('user_id', $request->user()->id)
            ->firstOrFail();

        $cartItem = $cart->items()->findOrFail($item);

        $cartItem->delete();

        return back()->with('success', 'Product removed from cart.');
    }
}
