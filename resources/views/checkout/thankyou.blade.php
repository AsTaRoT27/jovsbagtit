@extends('layouts.app')

@section('title', 'Order Receipt')

@section('content')
<div class="container mx-auto mt-10 bg-white dark:bg-gray-800 p-6 rounded shadow max-w-3xl text-gray-900 dark:text-gray-200" id="printable">
    <h1 class="text-3xl font-bold mb-2 text-center">Order Receipt</h1>
    <p class="text-center text-gray-600 dark:text-gray-400 mb-6">Order ID: #{{ $order->id }}</p>

    {{-- Customer Info --}}
    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-2">Customer Information</h2>
        <p><strong>Name:</strong> {{ $order->name }}</p>
        <p><strong>Email:</strong> {{ $order->email }}</p>
        <p><strong>Phone:</strong> {{ $order->phone ?? 'N/A' }}</p>
        <p><strong>Address:</strong> {{ $order->address }}</p>
        <p><strong>Payment Method:</strong>
            @if($order->payment_method == 'cod')
                Cash on Delivery
            @elseif($order->payment_method == 'paypal')
                PayPal
            @else
                {{ ucfirst($order->payment_method) }}
            @endif
        </p>
        <p><strong>Order Status:</strong>
            <span class="px-2 py-1 rounded text-white
                {{ $order->status == 'Pending' ? 'bg-yellow-500' :
                   ($order->status == 'Processing' ? 'bg-blue-500' :
                   ($order->status == 'Completed' ? 'bg-green-500' : 'bg-red-500')) }}">
                {{ $order->status }}
            </span>
        </p>
    </div>

    {{-- Order Items --}}
    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-2">Order Items</h2>
        <table class="w-full text-left border border-gray-300">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="py-2 px-3 border-b">Product</th>
                    <th class="py-2 px-3 border-b">Price</th>
                    <th class="py-2 px-3 border-b">Qty</th>
                    <th class="py-2 px-3 border-b">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td class="py-2 px-3 border-b">{{ $item->product->name }}</td>
                    <td class="py-2 px-3 border-b">{{ '₱' . number_format($item->price, 2) }}</td>
                    <td class="py-2 px-3 border-b">{{ $item->qty }}</td>
                    <td class="py-2 px-3 border-b">{{ '₱' . number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Total --}}
    <div class="text-right font-bold text-lg">
        Total: {{ '₱' . number_format($order->total, 2) }}
    </div>

    {{-- Print Button --}}
   {{-- Buttons --}}
<div class="mt-6 flex justify-center gap-4 no-print">
    <a href="{{ route('home') }}" 
       class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
        Continue Shopping
    </a>

    <button onclick="window.print()"
            class="bg-green-500 text-white px-6 py-3 rounded-xl shadow hover:bg-green-600 transition">
        Print Receipt 🖨️
    </button>
</div>


{{-- Print CSS --}}
<style>
@media print {
    body * {
        visibility: hidden; /* hide everything */
    }
    #printable, #printable * {
        visibility: visible; /* show only receipt */
    }
    #printable {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
    }
    .no-print {
        display: none !important; /* hide print button */
    }
}
</style>
@endsection
