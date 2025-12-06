@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="container mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Orders</h1>

    @if($orders->isEmpty())
        <p class="text-gray-500">No orders found.</p>
    @else
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="p-3 text-left">Order #</th>
                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-left">Items</th>
                    <th class="p-3 text-left">Subtotal</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-left">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($orders as $order)
                    @php
                        $totalItems = $order->items->sum('qty');
                        $subtotal = $order->items->sum(fn($item) => $item->price * $item->qty);

                        $badgeColor = match($order->status) {
                            'Pending' => 'bg-yellow-500',
                            'On the way' => 'bg-blue-500',
                            'Delivered' => 'bg-green-600',
                            'Cancelled' => 'bg-red-600',
                            default => 'bg-gray-500'
                        };
                    @endphp

                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $order->id }}</td>
                        <td class="p-3">{{ $order->user->name ?? 'Unknown' }}</td>
                        <td class="p-3">{{ $totalItems }}</td>
                        <td class="p-3">₱{{ number_format($subtotal, 2) }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-white {{ $badgeColor }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="p-3">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="text-blue-600 hover:underline">
                                View Order
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
