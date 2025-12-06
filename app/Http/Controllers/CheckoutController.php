<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\PayPalService;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = collect($cart)->sum(fn($item) =>
            $item['qty'] * $item['product']->price
        );

        return view('checkout.index', compact('cart', 'subtotal'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'payment_method' => 'required|in:paypal,cod',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Cart is empty'], 400)
                : redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();

        try {
            $total = collect($cart)->sum(fn($i) => $i['qty'] * $i['product']->price);

            $paymentStatus = $request->payment_method === 'cod' ? 'Paid' : 'Unpaid';

            $order = Order::create([
                'user_id' => Auth::id(),
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'total' => $total,
                'status' => 'Processing',      // Default system status
                'payment_status' => $paymentStatus,
                'payment_method' => $request->payment_method,
            ]);

            foreach ($cart as $item) {
                $product = Product::find($item['product']->id);

                if (!$product || $product->stock < $item['qty']) {
                    DB::rollBack();
                    return response()->json([
                        'error' => "Not enough stock for: {$item['product']->name}"
                    ], 400);
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $item['qty'] * $product->price,
                ]);

                $product->decrement('stock', $item['qty']);
            }

            DB::commit();
            session()->forget('cart');

            // COD Flow
            if ($request->payment_method === 'cod') {
                return redirect()->route('order.thankyou', $order->id)
                    ->with('success', 'Order placed successfully!');
            }

            // PayPal Flow
            $paypal = new PayPalService();
            $approvalUrl = $paypal->createOrder($order->total, $order->id);

            if (!$approvalUrl) {
                return response()->json(['error' => 'PayPal order creation failed'], 500);
            }

            return response()->json([
                'success' => true,
                'approval_url' => $approvalUrl,
                'order_id' => $order->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return $request->expectsJson()
                ? response()->json(['error' => 'Order failed: ' . $e->getMessage()], 500)
                : back()->with('error', 'Order Failed: ' . $e->getMessage());
        }
    }

    public function buyNow($id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return back()->with('error', 'Product is out of stock!');
        }

        session()->forget('cart');

        session()->put('cart', [
            $id => [
                'product' => $product,
                'qty' => 1
            ]
        ]);

        return redirect()->route('checkout.show');
    }

    public function thankyou($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('checkout.thankyou', compact('order'));
    }
}
