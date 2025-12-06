@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Products</h2>

    <a href="{{ route('admin.products.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        + Add Product
    </a>
</div>

@if($products->isEmpty())
    <p class="text-gray-600">No products available.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
            <div class="bg-white p-4 rounded shadow hover:shadow-lg">

                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="w-full h-72 object-cover rounded mb-3">
                @endif

                <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
                <p class="text-gray-600">{{ '₱' . number_format($product->price, 2) }}</p>

                <div class="mt-3 flex gap-2">
                    <a href="{{ route('admin.products.edit', $product->id) }}"
                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                        Edit
                    </a>

                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                          method="POST" onsubmit="return confirm('Confirm delete?');">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm">
                            Delete
                        </button>
                    </form>
                </div>

            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-6 flex justify-center">
        {{ $products->links() }}
    </div>
@endif
@endsection
