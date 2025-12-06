@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="h-85v overflow-auto p-4 flex flex-col">

    <h2 class="text-2xl font-bold mb-6">All Products</h2>

    @if($products->isEmpty())
        <p class="text-gray-600">No products available.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="bg-white p-4 rounded shadow hover:shadow-lg transition">

                    <!-- Product Image Container with white background -->
                    <div class="w-full h-[250px] bg-white rounded-lg overflow-hidden flex items-center justify-center mb-3">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-contain">
                        @else
                            <span class="text-gray-400 text-sm">No Image</span>
                        @endif
                    </div>

                    <!-- Product Details -->
                    <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
                    <p class="text-gray-700">{{ '₱' . number_format($product->price, 2) }}</p>

                    <!-- View Details Button -->
                    <a href="{{ route('products.show', $product->slug) }}"
                       class="mt-3 inline-block bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm">
                       View Details
                    </a>

                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $products->onEachSide(1)->links() }}
        </div>
    @endif

</div>
@endsection
