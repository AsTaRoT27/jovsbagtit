@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-lg p-8 mt-10">

    <h2 class="text-2xl font-bold mb-6">Change Password</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="mb-4 p-3 bg-red-200 text-red-800 rounded">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profile.updatePassword') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-1">Current Password</label>
            <input type="password" name="current_password"
                   class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">New Password</label>
            <input type="password" name="password"
                   class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Confirm New Password</label>
            <input type="password" name="password_confirmation"
                   class="w-full border rounded px-3 py-2" required>
        </div>

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded">
            Update Password
        </button>
    </form>
</div>
@endsection
    