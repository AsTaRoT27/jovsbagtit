@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-lg shadow">

    <h1 class="text-3xl font-bold mb-6">About Our Music Shop</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Container 1 -->
        <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
            <img src="/images/about1.jpg" class="rounded mb-3">
            <p class="text-gray-700 dark:text-gray-300">
                Your documentary description here...
            </p>
        </div>

        <!-- Container 2 -->
        <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
            <img src="/images/about2.jpg" class="rounded mb-3">
            <p class="text-gray-700 dark:text-gray-300">
                Another section description...
            </p>
        </div>

        <!-- Container 3 -->
        <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
            <img src="/images/about3.jpg" class="rounded mb-3">
            <p class="text-gray-700 dark:text-gray-300">
                Add more info here...
            </p>
        </div>

        <!-- Container 4 -->
        <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
            <img src="/images/about4.jpg" class="rounded mb-3">
            <p class="text-gray-700 dark:text-gray-300">
                Final documentary section...
            </p>
        </div>

    </div>
</div>
@endsection
