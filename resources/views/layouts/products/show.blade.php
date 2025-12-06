@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="bg-white p-6 rounded shadow flex flex-col md:flex-row gap-6">
    <div class="flex-1">
        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-auto rounded">
    </div>
    <div class="flex-1">
        <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
        <p class="text-gray-700 mt-2">${{ number_format($product->price,2) }}</p>
        <p class="mt-4">{{ $product->description }}</p>

        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-4">
            @csrf
            <label>Quantity</label>
            <input type="number" name="qty" value="1" min="1" class="border px-2 py-1 w-20">
            <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded ml-2">Add to Cart</button>
        </form>
    </div>
</div>
@endsection
