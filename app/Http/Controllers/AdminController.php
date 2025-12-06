<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Message;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalUsers = User::where('role', 'customer')->count();
        $recentOrders = Order::latest()->take(5)->get();

        // Total revenue (in peso)
        $totalRevenue = Order::sum('total');

        // Recent messages
        $messages = Message::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalProducts',
            'totalUsers',
            'recentOrders',
            'messages',
            'totalRevenue'
        ));
    }
}
