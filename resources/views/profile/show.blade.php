@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="max-w-md mx-auto mt-12 p-6 bg-white rounded-xl shadow-lg border border-gray-200">

    <!-- Profile Avatar -->
    <div class="flex flex-col items-center">
        <form action="{{ route('profile.update.avatar') }}" method="POST" enctype="multipart/form-data" class="flex flex-col items-center">
            @csrf
            @method('PATCH')

            <!-- Avatar Container -->
            <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-gray-300 cursor-pointer hover:ring-2 hover:ring-indigo-400 transition">
                @if(auth()->user()->profile_photo)
                    <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="Profile" class="w-full h-full object-cover">
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-400 mx-auto my-auto" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4H21.6v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                    </svg>
                @endif
            </div>

            <input type="file" name="profile_photo" class="mt-2 block text-sm text-gray-500 cursor-pointer text-center" onchange="this.form.submit()">
            <p class="text-gray-400 text-xs mt-1 text-center">Click to change profile picture</p>
        </form>

        <!-- Name -->
        <h2 class="mt-4 text-2xl font-semibold text-gray-800 text-center">
            {{ auth()->user()->name }}
        </h2>

        <!-- Email -->
        <p class="text-gray-500 text-sm text-center">
            {{ auth()->user()->email }}
        </p>
    </div>

    <!-- Tabs -->
    <div class="flex justify-center mt-6 gap-4 text-sm font-medium border-b border-gray-200 pb-3">
        <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-indigo-600 transition">Profile Info</a>
        <a href="{{ route('profile.password') }}" class="text-gray-600 hover:text-indigo-600 transition">Password</a>
        <a href="{{ route('profile.address') }}" class="text-gray-600 hover:text-indigo-600 transition">Delivery Address</a>
        <a href="{{ route('profile.delete') }}" class="text-red-500 font-semibold hover:text-red-600 transition">Delete Account</a>
    </div>

    <!-- Delete Account Box -->
    <div class="mt-6 p-5 bg-gray-50 border border-red-200 rounded-lg shadow-sm">
        <h3 class="text-lg font-semibold text-red-600">Delete Account</h3>
        <p class="text-gray-600 mt-2 text-sm">
            This action is permanent and cannot be undone.
        </p>

        <form action="{{ route('profile.destroy') }}" method="POST" class="mt-4 space-y-3">
            @csrf
            @method('DELETE')

            <label class="block text-gray-700 font-medium text-sm">Enter Password to Confirm</label>
            <input type="password" name="password"
                class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-red-300">

            <button type="submit"
                class="w-full mt-3 bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition">
                Delete My Account
            </button>
        </form>
    </div>

</div>
@endsection
