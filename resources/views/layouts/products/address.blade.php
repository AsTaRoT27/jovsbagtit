@extends('layouts.app')

@section('title', 'Delivery Address')

@section('content')
<div class="max-w-lg mx-auto mt-10 p-6 bg-white shadow rounded-lg">

    <h2 class="text-2xl font-semibold mb-4">Delivery Address</h2>

    @if (session('success'))
        <p class="text-green-600 mb-3">{{ session('success') }}</p>
    @endif

    <form action="{{ route('profile.update.address') }}" method="POST">
        @csrf

        <label class="block mb-2 font-medium">Full Address</label>
        <textarea name="address" rows="4"
            class="w-full border rounded-lg p-2">{{ auth()->user()->address }}</textarea>

        <button class="mt-5 w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600">
            Save Address
        </button>
    </form>

</div>
@endsection
