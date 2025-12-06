<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // Show cart
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['qty'] * $item['product']->price;
        });

        return view('cart.index', compact('cart', 'subtotal'));
    }

    // Add to cart
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return back()->with('error', 'Product is out of stock!');
        }

        $qty = max(1, (int) ($request->qty ?? 1));

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $newQty = $cart[$id]['qty'] + $qty;
            $cart[$id]['qty'] = min($newQty, $product->stock);
        } else {
            $cart[$id] = [
                'product' => $product,
                'qty' => min($qty, $product->stock),
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    // Update cart item quantity
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if (!isset($cart[$id])) return back();

        $product = $cart[$id]['product'];
        $qty = max(1, (int) $request->qty);

        $cart[$id]['qty'] = min($qty, $product->stock);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    // Remove item from cart
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item removed!');
    }

    // Clear all cart
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }

    // Buy Now — checkout only one product with quantity
    public function buyNow(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return back()->with('error', 'Product is out of stock!');
        }

        $qty = max(1, (int) ($request->qty ?? 1));
        $qty = min($qty, $product->stock);

        session()->put('cart', [
            $id => [
                'product' => $product,
                'qty' => $qty,
            ]
        ]);

        return redirect()->route('checkout.show')->with('success', 'Proceed to checkout!');
    }
}
