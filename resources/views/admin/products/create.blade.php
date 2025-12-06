@extends('layouts.admin')

@section('title','Add Product')

@section('content')
<div class="max-w-3xl mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-6">Add New Product</h1>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Product Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="border p-2 w-full" required>
            @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="border p-2 w-full" required>{{ old('description') }}</textarea>
            @error('description') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Price (₱)</label>
            <input type="number" name="price" value="{{ old('price') }}" step="0.01" class="border p-2 w-full" required>
            @error('price') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Stock</label>
            <input type="number" name="stock" value="{{ old('stock') }}" class="border p-2 w-full" required>
            @error('stock') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Category</label>
            <select name="category_id" class="border p-2 w-full" required>
                <option value="">-- Select Category --</option>
                <option value="1" {{ old('category_id') == 1 ? 'selected' : '' }}>Drum</option>
                <option value="2" {{ old('category_id') == 2 ? 'selected' : '' }}>Electric Guitar</option>
                <option value="3" {{ old('category_id') == 3 ? 'selected' : '' }}>Violin</option>
                <option value="4" {{ old('category_id') == 4 ? 'selected' : '' }}>Keyboard</option>
            </select>
            @error('category_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Product Image</label>
            <input type="file" name="image" class="border p-2 w-full">
            @error('image') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Add Product
        </button>
    </form>
</div>
@endsection
