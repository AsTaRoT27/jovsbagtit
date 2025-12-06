<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class AdminSearchController extends Controller
{
    public function search(Request $request)
    {
        $q = trim($request->query('q', ''));

        // If empty query — return empty results
        if ($q === '') {
            return $request->wantsJson()
                ? response()->json([
                    'products' => [],
                    'orders' => [],
                    'customers' => []
                ])
                : view('admin.search-results', [
                    'products' => [],
                    'orders' => [],
                    'customers' => [],
                    'q' => $q
                ]);
        }

        // ⭐ Products search
        $products = Product::where('name', 'like', "%{$q}%")
            ->limit(8)
            ->get(['id', 'name', 'slug']);

        // ⭐ Orders search (ID, status, guest info, linked user info)
        $orders = Order::where('id', $q)
            ->orWhere('status', 'like', "%{$q}%")
            ->orWhere('name', 'like', "%{$q}%") // Guest order name
            ->orWhere('email', 'like', "%{$q}%") // Guest order email
            ->orWhereHas('user', function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
            })
            ->limit(8)
            ->get(['id', 'name', 'email', 'status', 'created_at']);

        // ⭐ Users / Customers search
        $customers = User::where('name', 'like', "%{$q}%")
            ->orWhere('email', 'like', "%{$q}%")
            ->limit(8)
            ->get(['id', 'name', 'email']);

        // JSON (AJAX) search response
        if ($request->wantsJson()) {
            return response()->json([
                'products' => $products,
                'orders' => $orders,
                'customers' => $customers,
            ]);
        }

        // Blade view response
        return view('admin.search-results', compact(
            'products', 'orders', 'customers', 'q'
        ));
    }
}
