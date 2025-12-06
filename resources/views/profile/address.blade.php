@extends('layouts.app')

@section('title', 'My Address')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md p-6 rounded-lg mt-10">

    <h2 class="text-2xl font-bold mb-6">My Address</h2>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Address Form -->
    <form action="{{ route('profile.update.address') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- FULL NAME (DB: name) -->
            <div>
                <label class="block font-bold mb-1">Full Name</label>
                <input type="text" name="name" 
                       value="{{ auth()->user()->name }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <!-- PHONE -->
            <div>
                <label class="block font-bold mb-1">Phone Number</label>
                <input type="text" name="phone" 
                       value="{{ auth()->user()->phone }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <!-- ADDRESS -->
            <div class="md:col-span-2">
                <label class="block font-bold mb-1">Street Address</label>
                <input type="text" name="address" 
                       value="{{ auth()->user()->address }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <!-- CITY -->
            <div>
                <label class="block font-bold mb-1">City</label>
                <input type="text" name="city" 
                       value="{{ auth()->user()->city }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <!-- ZIPCODE (DB: zipcode) -->
            <div>
                <label class="block font-bold mb-1">Postal Code</label>
                <input type="text" name="zipcode" 
                       value="{{ auth()->user()->zipcode }}"
                       class="w-full border p-2 rounded" required>
            </div>

        </div>

        <button type="submit"
                class="mt-6 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update Address
        </button>
    </form>

</div>
@endsection
