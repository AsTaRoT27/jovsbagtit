@extends('layouts.admin')

@section('title','Admin Dashboard')

@section('content')
<div class="w-full min-h-screen px-4 sm:px-6 md:px-10 lg:px-16 py-10">

    <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 mb-10">
        Admin Dashboard
    </h1>

    <!-- Stats Boxes -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mt-10">

        <!-- Total Orders -->
        <div class="p-6 bg-gradient-to-br from-blue-600 to-blue-800 text-white rounded-2xl shadow-xl flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold opacity-90">Total Orders</h2>
                <p class="text-5xl font-bold mt-2">{{ $totalOrders }}</p>
            </div>
            <div class="opacity-70">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.293 6.293A1 1 0 007 20h10a1 1 0 00.97-.757L21 9M7 13l4-8h4" />
                </svg>
            </div>
        </div>

        <!-- Total Products -->
        <div class="p-6 bg-gradient-to-br from-green-600 to-green-800 text-white rounded-2xl shadow-xl flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold opacity-90">Total Products</h2>
                <p class="text-5xl font-bold mt-2">{{ $totalProducts }}</p>
            </div>
            <div class="opacity-70">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M20 13V6a2 2 0 00-2-2h-3m5 9a2 2 0 11-4 0 2 2 0 014 0zM9 21H6a2 2 0 01-2-2v-3m5 5a2 2 0 110-4 2 2 0 010 4zm0-5V6a2 2 0 012-2h3m-5 9a2 2 0 104 0 2 2 0 00-4 0z" />
                </svg>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="p-6 bg-gradient-to-br from-yellow-500 to-yellow-700 text-white rounded-2xl shadow-xl flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold opacity-90">Total Customers</h2>
                <p class="text-5xl font-bold mt-2">{{ $totalUsers }}</p>
            </div>
            <div class="opacity-70">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
        </div>

        <!-- Total Revenue (Wider Card) -->
        <div class="p-6 bg-gradient-to-br from-purple-600 to-purple-800 text-white rounded-2xl shadow-xl flex items-center justify-between col-span-1 sm:col-span-2 lg:col-span-2">
            <div>
                <h2 class="text-lg font-semibold opacity-90">Total Revenue</h2>
                <p class="text-5xl font-bold mt-2">
                    ₱{{ number_format($totalRevenue, 2) }}
                </p>
            </div>
            <div class="opacity-70">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 8c-3.314 0-6 1.567-6 3.5S8.686 15 12 15s6-1.567 6-3.5S15.314 8 12 8z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 3v5m0 10v3" />
                </svg>
            </div>
        </div>

    </div>

    <!-- Recent Messages -->
    <div class="mt-16">
        <h2 class="text-3xl font-bold mb-6">Recent Messages</h2>
        @if($messages->count() == 0)
            <p class="text-gray-600">No messages yet.</p>
        @else
            <div class="bg-white rounded-xl shadow-lg p-6">
                @foreach($messages as $msg)
                    <div class="border-b py-4">
                        <p class="font-semibold text-lg">{{ $msg->name }}</p>
                        <p class="text-gray-600 text-sm">{{ $msg->email }}</p>
                        <p class="mt-2 text-gray-700">{{ $msg->message }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $msg->created_at->diffForHumans() }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
