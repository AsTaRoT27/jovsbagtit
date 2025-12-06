@extends('layouts.app')

@section('title', 'Cart')

@section('content')
<h1 class="text-2xl font-bold mb-4">Your Cart</h1>

@if(session('cart') && count(session('cart')) > 0)
    <div class="bg-white rounded shadow p-4">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b">
                    <th class="py-2">Image</th>
                    <th class="py-2">Product</th>
                    <th class="py-2">Price</th>
                    <th class="py-2">Quantity</th>
                    <th class="py-2">Subtotal</th>
                    <th class="py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($cart as $id => $item)
                    @php
                        $subtotal = $item['qty'] * $item['product']->price;
                        $total += $subtotal;
                    @endphp
                    <tr class="border-b">
                        <td class="py-2 text-center">
                            @if($item['product']->image)
                                <img src="{{ asset('storage/' . $item['product']->image) }}"
                                    class="w-16 h-16 object-cover rounded mx-auto">
                            @else
                                <span class="text-gray-500 italic">No Image</span>
                            @endif
                        </td>

                        <td class="py-2">{{ $item['product']->name }}</td>

                        <td class="py-2">${{ number_format($item['product']->price, 2) }}</td>

                        <td class="py-2">
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <input type="number" name="qty" value="{{ $item['qty'] }}" min="1"
                                    class="w-16 border rounded p-1 text-center">
                                <button class="bg-blue-500 text-white px-2 py-1 rounded text-sm">
                                    Update
                                </button>
                            </form>
                        </td>

                        <td class="py-2 font-semibold">
                            ${{ number_format($subtotal, 2) }}
                        </td>

                        <td class="py-2">
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                <button class="bg-red-500 text-white px-2 py-1 rounded text-sm"
                                    onclick="return confirm('Remove item from cart?')">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-right mt-4 font-bold text-lg">
            Total: ${{ number_format($total, 2) }}
        </div>

        <a href="{{ route('checkout.show') }}"
            class="bg-green-600 text-white px-4 py-2 rounded mt-4 inline-block hover:bg-green-700">
            Proceed to Checkout
        </a>
    </div>
@else
    <p>Your cart is empty.</p>
@endif
@endsection
