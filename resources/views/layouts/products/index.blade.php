@extends('layouts.app')

@section('title', 'Products')

@section('content')
<h2 class="text-2xl font-bold mb-4">Products</h2>

@if($products->isEmpty())
    <p class="text-gray-600">No products available.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
            <div class="bg-white p-4 rounded shadow hover:shadow-lg">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="w-full h-40 object-cover rounded mb-3">
                @endif

                <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
                <p class="text-gray-600">${{ number_format($product->price, 2) }}</p>

                <a href="{{ route('products.show', $product->slug) }}"
                   class="text-blue-600 hover:underline mt-2 inline-block">
                    View Details
                </a>
            </div>
        @endforeach
    </div>
@endif
@endsection
