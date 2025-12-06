@extends('layouts.app')

@section('content')

    {{-- HERO --}}
    <x-hero />

    {{-- CATEGORIES SECTION --}}
    <section id="categories" class="mt-12">
        <div class="text-center md:text-left">
            <h2 class="text-2xl sm:text-3xl font-bold mb-6 text-blue-600">
                Shop by Category
            </h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <!-- Category Item -->
            @php
                $categories = [
                    ['name' => 'Electric Guitars', 'slug' => 'electric-guitar', 'img' => '/images/guitar.jpg'],
                    ['name' => 'Keyboards', 'slug' => 'keyboard', 'img' => '/images/keyboard.jpeg'],
                    ['name' => 'Violins', 'slug' => 'violin', 'img' => '/images/violin.jpg'],
                    ['name' => 'Drums', 'slug' => 'drum', 'img' => '/images/drum.jpeg'],
                ];
            @endphp

            @foreach($categories as $cat)
                <a href="{{ route('products.index', ['category' => $cat['slug']]) }}"
                   class="group bg-white dark:bg-gray-800 shadow-lg p-4 rounded-xl flex flex-col items-center text-center hover:scale-105 transition-all duration-300">
                    <img src="{{ $cat['img'] }}" class="w-20 sm:w-24 h-20 sm:h-24 object-contain mb-3 group-hover:rotate-1 transition-all">
                    <span class="text-[13px] sm:text-base font-semibold">
                        {{ $cat['name'] }}
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- FEATURED PRODUCTS --}}
    <section class="mt-16">
        <div class="text-center md:text-left">
            <h2 class="text-2xl sm:text-3xl font-bold mb-6">
                Featured Products
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <x-product-card name="Electric Guitar" image="images/guitar.jpg" />
            <x-product-card name="Professional Keyboard" image="images/keyboard.jpeg" />
            <x-product-card name="Acoustic Drum Set" image="images/drum.jpeg" />
        </div>
    </section>

@endsection
