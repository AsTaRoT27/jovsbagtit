@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<h1 class="text-2xl font-bold mb-4">My Orders</h1>

@if($orders->isEmpty())
    <p>You have no orders yet.</p>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
            <div class="bg-white shadow rounded p-4 flex justify-between items-center">
                <div>
                    <p><strong>Order #:</strong> {{ $order->id }}</p>

                    <p><strong>Status:</strong>
                        <span class="px-2 py-1 rounded text-white
                        @if($order->status == 'Pending') bg-yellow-500
                        @elseif($order->status == 'Processing') bg-blue-500
                        @elseif($order->status == 'Completed') bg-green-500
                        @else bg-red-500 @endif">
                            {{ $order->status }}
                        </span>
                    </p>

                    <p><strong>Total Items:</strong>
                        {{ $order->items->sum('qty') }}
                    </p>

                    <p><strong>Total Amount:</strong>
                        {{ '₱' . number_format($order->total, 2) }}
                    </p>

                    <p><small>Placed: {{ $order->created_at->format('M d, Y') }}</small></p>
                </div>

                <a href="{{ route('orders.show', $order->id) }}"
                   class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    View
                </a>
            </div>
        @endforeach
    </div>
@endif

@endsection
