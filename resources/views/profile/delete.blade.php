@extends('layouts.app')

@section('title', 'Delete Account')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white dark:bg-gray-800 shadow-md rounded-xl p-6">

    <!-- HEADER -->
    <div class="flex flex-col items-center">
        <div class="w-28 h-28 rounded-full bg-gray-300 dark:bg-gray-700 flex items-center justify-center">
            <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}"
                 class="w-28 h-28 rounded-full object-cover">
        </div>

        <h2 class="text-2xl font-bold mt-4">{{ Auth::user()->name }}</h2>
        <p class="text-gray-600 dark:text-gray-300">{{ Auth::user()->email }}</p>
    </div>

    <!-- TABS -->
    <div class="flex justify-around mt-6 border-b pb-2 text-sm font-medium">
        <a href="{{ route('profile.show') }}" class="hover:text-blue-600">Profile Info</a>
        <a href="{{ route('profile.password') }}" class="hover:text-blue-600">Password</a>
        <a href="{{ route('orders.index') }}" class="hover:text-blue-600">Recent Orders</a>
        <a class="text-red-600 border-b-2 border-red-600 pb-1">Delete Account</a>
    </div>

    <!-- DELETE SECTION -->
    <div class="mt-6">
        <h3 class="text-xl font-bold text-red-600 mb-2">Delete Account</h3>
        <p class="text-gray-600 dark:text-gray-300 mb-4">
            This action is permanent and cannot be undone.
        </p>

        <form action="{{ route('profile.destroy') }}" method="POST" class="space-y-4">
            @csrf
            @method('DELETE')

            <label class="block text-sm font-medium">Enter Password to Confirm</label>
            <input type="password" name="password"
                   class="w-full border rounded px-3 py-2 dark:bg-gray-700">

            <button class="bg-red-600 text-white px-4 py-2 rounded w-full">
                Delete My Account
            </button>
        </form>
    </div>

</div>
@endsection
