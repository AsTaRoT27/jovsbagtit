@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-4">Order #{{ $order->id }}</h1>

    @if(session('success'))
        <p class="text-green-600 mb-4">{{ session('success') }}</p>
    @endif

    <div class="mb-4 space-y-1">
        <p><strong>Customer Name:</strong> {{ $order->user->name ?? 'Unknown' }}</p>
        <p><strong>Status:</strong>
            <span class="px-2 py-1 rounded text-white
                @if($order->status == 'pending') bg-yellow-500
                @elseif($order->status == 'on-the-way') bg-blue-500
                @elseif($order->status == 'delivered') bg-green-600
                @else bg-red-600 @endif">
                {{ ucfirst($order->status) }}
            </span>
        </p>
        <p><strong>Total Price:</strong> {{ '₱' . number_format($order->items->sum(fn($item) => $item->price * $item->qty), 2) }}</p>
        <p><strong>Placed On:</strong> {{ $order->created_at->format('M d, Y H:i A') }}</p>
    </div>

    <h2 class="text-xl font-semibold mb-3">Order Items</h2>

    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Image</th>
                <th class="p-2 border">Product</th>
                <th class="p-2 border">Qty</th>
                <th class="p-2 border">Price</th>
                <th class="p-2 border">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                @php $product = $item->product; @endphp
                <tr>
                    <td class="p-2 border text-center">
                        @if($product && $product->image && file_exists(storage_path('app/public/' . $product->image)))
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-16 h-16 object-cover rounded mx-auto">
                        @else
                            <span class="text-gray-500 italic">No Image</span>
                        @endif
                    </td>
                    <td class="p-2 border">{{ $product->name ?? 'Deleted Product' }}</td>
                    <td class="p-2 border text-center">{{ $item->qty }}</td>
                    <td class="p-2 border">{{ '₱' . number_format($item->price, 2) }}</td>
                    <td class="p-2 border">{{ '₱' . number_format($item->price * $item->qty, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Update Order Status Form --}}
    @if(session('success'))
        <div class="bg-green-500 text-white p-2 rounded mb-3">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
        @csrf

        <select name="status" class="border p-2 rounded w-48">
            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Canceled</option>
        </select>

        <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition mt-2">
            Update Status
        </button>
    </form>

    <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:underline block mt-4">
        ← Back to Orders
    </a>

</div>
@endsection
