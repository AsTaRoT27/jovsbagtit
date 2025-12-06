<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class UserOrderController extends Controller
{
    // Show all orders for the authenticated user
    public function userOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Show a single order with its items and products
    public function show($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    // Cancel Order
    public function cancelOrder($id)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($id);

        if (!in_array($order->status, ['Pending', 'Processing'])) {
            return back()->with('error', 'You can no longer cancel this order.');
        }

        $order->status = 'Cancelled';
        $order->payment_status = 'Unpaid';
        $order->save();

        return redirect()->route('orders.index')
            ->with('success', 'Order cancelled successfully.');
    }

    // PRINT RECEIPT (HTML)
    public function downloadReceipt($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('orders.print', compact('order'));
    }
}
