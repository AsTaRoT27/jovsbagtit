<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminController extends Controller
{
    // ================= DASHBOARD =================
    public function dashboard()
    {
        // Total counts
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalUsers = User::where('role', 'customer')->count();

        // Recent Orders
        $recentOrders = Order::latest()->take(5)->get();

        // TOTAL REVENUE
        // If you want only completed orders -> use where('status', 'completed')
        $totalRevenue = Order::sum('total');

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalProducts',
            'totalUsers',
            'recentOrders',
            'totalRevenue'
        ));
    }

    // ================= MESSAGES =================
    public function messages()
    {
        // Get all messages, latest first
        $messages = Message::latest()->get();
        return view('admin.messages.index', compact('messages'));
    }

    public function showMessage($id)
    {
        $message = Message::findOrFail($id);

        // Mark as read if not yet read
        if (!$message->is_read) {
            $message->update(['is_read' => 1]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function markAsRead($id)
    {
        $message = Message::findOrFail($id);
        $message->update(['is_read' => 1]);

        return redirect()->back()->with('success', 'Message marked as read.');
    }
}
