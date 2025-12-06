@extends('layouts.app')

@section('title','Reset Password')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-6 text-center">Reset Password</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-4">
            <label for="email" class="block mb-1 font-medium">Email</label>
            <input id="email" type="email" name="email" class="border p-2 w-full rounded" required>
        </div>

        <div class="mb-4">
            <label for="password" class="block mb-1 font-medium">New Password</label>
            <input id="password" type="password" name="password" class="border p-2 w-full rounded" required>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="block mb-1 font-medium">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="border p-2 w-full rounded" required>
        </div>

        <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Reset Password
        </button>
    </form>
</div>
@endsection
