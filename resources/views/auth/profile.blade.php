@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded shadow mt-6">
    <h2 class="text-2xl font-bold mb-6">Your Profile</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <p class="bg-green-100 text-green-700 p-2 rounded mb-4">
            {{ session('success') }}
        </p>
    @endif

    {{-- Profile Update Form --}}
    <form action="{{ route('profile.update') }}" method="POST" class="mb-8">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="font-semibold">Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded"
                   value="{{ old('name', $user->name) }}">
            @error('name')
                <span class="text-red-600 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="font-semibold">Email</label>
            <input type="email" name="email" class="w-full border p-2 rounded"
                   value="{{ old('email', $user->email) }}">
            @error('email')
                <span class="text-red-600 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update Profile
        </button>
    </form>

    <hr class="my-6">

    {{-- Password Update Form --}}
    <h3 class="text-xl font-semibold mb-4">Change Password</h3>

    <form action="{{ route('profile.password') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="font-semibold">Current Password</label>
            <input type="password" name="current_password" class="w-full border p-2 rounded">
            @error('current_password')
                <span class="text-red-600 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="font-semibold">New Password</label>
            <input type="password" name="password" class="w-full border p-2 rounded">
            @error('password')
                <span class="text-red-600 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="font-semibold">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full border p-2 rounded">
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Update Password
        </button>
    </form>
</div>
@endsection
