@extends('layouts.app')

@section('title', 'Profile Info')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6 mt-10">

    <h1 class="text-3xl font-bold mb-6">Profile Information</h1>

    <!-- USER BASIC INFO -->
    <div class="space-y-4">
        <div>
            <h2 class="font-semibold text-gray-700">Name</h2>
            <p class="text-gray-900">{{ auth()->user()->name }}</p>
        </div>

        <div>
            <h2 class="font-semibold text-gray-700">Email</h2>
            <p class="text-gray-900">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <!-- ADDRESS INFO -->
    <div class="mt-6 border-t pt-6">
        <h2 class="text-xl font-semibold mb-4">Address Details</h2>

        @if(auth()->user()->address)
            <p><strong>Street:</strong> {{ auth()->user()->address->street }}</p>
            <p><strong>City:</strong> {{ auth()->user()->address->city }}</p>
            <p><strong>Zipcode:</strong> {{ auth()->user()->address->zipcode }}</p>
        @else
            <p class="text-gray-500 italic">No address added yet.</p>
        @endif
    </div>

    <!-- EDIT BUTTON -->
    <div class="mt-6 flex justify-end">
        <a href="{{ route('profile.edit') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            Edit Address
        </a>
    </div>
</div>
@endsection
