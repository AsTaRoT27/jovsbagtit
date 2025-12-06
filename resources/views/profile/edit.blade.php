@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">

    <h2 class="text-2xl font-bold mb-5">Profile Info</h2>

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-1">Name</label>
            <input type="text" name="name"
                   value="{{ old('name', auth()->user()->name) }}"
                   class="w-full p-2 border rounded">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Email</label>
            <input type="email" name="email"
                   value="{{ old('email', auth()->user()->email) }}"
                   class="w-full p-2 border rounded">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Birthday</label>
            <input type="date" name="birthday"
                   value="{{ old('birthday', auth()->user()->birthday) }}"
                   class="w-full p-2 border rounded">
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update Profile
        </button>
    </form>
</div>
@endsection
