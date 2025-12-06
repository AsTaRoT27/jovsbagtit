@extends('layouts.admin')


@section('title', 'Product Details')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">{{ $product->name }}</h1>

    <div class="grid grid-cols-2 gap-6">
        
        <!-- Product Image -->
        <div>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     class="w-full rounded shadow">
            @else
                <div class="p-4 bg-gray-200 text-gray-600 text-center rounded">
                    No Image Available
                </div>
            @endif
        </div>

        <!-- Info -->
        <div>
            <p><strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}</p>
            <p><strong>Price:</strong> ₱{{ number_format($product->price, 2) }}</p>
            <p><strong>Stock:</strong> {{ $product->stock }}</p>
            <p class="mt-4 text-gray-700">{{ $product->description }}</p>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('admin.products.edit', $product->id) }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded">
                    Edit
                </a>

                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                      onsubmit="return confirm('Delete this product?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-4 py-2 bg-red-600 text-white rounded">
                        Delete
                    </button>
                </form>
            </div>
        </div>

    </div>

    <div class="mt-6">
        <a href="{{ route('admin.products.index') }}" class="text-blue-500 hover:underline">
            ← Back to Products
        </a>
    </div>
</div>
@endsection
