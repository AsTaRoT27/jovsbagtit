@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Order #{{ $order->id }}</h1>

    <p><strong>Status:</strong> 
        <span class="px-3 py-1 rounded text-white
            @if($order->status == 'Pending') bg-yellow-500
            @elseif($order->status == 'Processing') bg-blue-500
            @elseif($order->status == 'Completed') bg-green-600
            @else bg-red-600 @endif
        ">
            {{ $order->status }}
        </span>
    </p>

    <p class="mt-2"><strong>Total:</strong> {{ '₱' . number_format($order->items->sum(fn($item) => $item->price * $item->qty), 2) }}</p>

    <h2 class="text-xl font-semibold mt-4 mb-2">Items</h2>

    <table class="w-full border mt-2">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">Image</th>
                <th class="border p-2">Product</th>
                <th class="border p-2">Quantity</th>
                <th class="border p-2">Price</th>
                <th class="border p-2">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                @php $product = $item->product; @endphp
            <tr>
                <td class="border p-2 text-center">
                    @if($product && $product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             class="w-16 h-16 object-cover rounded mx-auto" alt="{{ $product->name }}">
                    @else
                        <span class="text-gray-500 italic">No Image</span>
                    @endif
                </td>
                <td class="border p-2">{{ $product->name ?? 'Product Deleted' }}</td>
                <td class="border p-2 text-center">{{ $item->qty }}</td>
                <td class="border p-2">{{ '₱' . number_format($item->price, 2) }}</td>
                <td class="border p-2">{{ '₱' . number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Cancel Order Button --}}
    @if(in_array($order->status, ['Pending', 'Processing']))
        <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="mt-4">
            @csrf
            @method('PATCH')
            <button type="submit" 
                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
                onclick="return confirm('Are you sure you want to cancel this order?');">
                Cancel Order
            </button>
        </form>
    @else
        <p class="text-gray-500 mt-4 italic">
            ❌ You can no longer cancel this order.
        </p>
    @endif

    {{-- Print / PDF Buttons --}}
    <div class="mt-4 flex gap-4">
        <button onclick="window.print()" 
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Print Receipt
        </button>

        <a href="{{ route('orders.pdf', $order->id) }}" target="_blank"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Download PDF
        </a>
    </div>

    <a href="{{ route('orders.index') }}" class="text-blue-600 underline mt-4 inline-block">
        ← Back to Orders
    </a>
</div>
@endsection
