@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<h2 class="text-xl font-bold mb-4">Shop by Category</h2>

<div class="grid md:grid-cols-3 gap-6">
    @foreach($categories as $category)
        <a href="{{ route('products.index', ['category' => $category->slug]) }}"
           class="p-4 bg-white dark:bg-gray-700 shadow rounded text-center hover:bg-blue-200 dark:hover:bg-blue-600">
            {{ $category->name }}
        </a>
    @endforeach
</div>
@endsection
