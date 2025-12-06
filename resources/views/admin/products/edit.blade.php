@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-4">Edit Product</h2>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Product Name -->
        <label class="block mb-2 font-semibold">Product Name</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}"
               class="w-full border rounded p-2 mb-4" required>

        <!-- Description -->
        <label class="block mb-2 font-semibold">Description</label>
        <textarea name="description" rows="4"
                  class="w-full border rounded p-2 mb-4"
                  required>{{ old('description', $product->description) }}</textarea>

        <!-- Price -->
        <label class="block mb-2 font-semibold">Price</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
               class="w-full border rounded p-2 mb-4" required>

        <!-- Stock -->
        <label class="block mb-2 font-semibold">Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
               class="w-full border rounded p-2 mb-4" required>

        <!-- Category -->
        <label class="block mb-2 font-semibold">Category</label>
        <select name="category_id" class="w-full border rounded p-2 mb-4" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <!-- Image Upload -->
        <label class="block mb-2 font-semibold">Product Image</label>
        <input type="file" name="image" class="w-full border rounded p-2 mb-4">

        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}"
                 class="w-32 h-32 object-cover rounded mb-4">
        @endif

        <!-- Save Button -->
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save Changes
        </button>

        <a href="{{ route('admin.products.index') }}"
           class="ml-3 text-gray-600 hover:underline">
            Cancel
        </a>

    </form>

</div>
@endsection
