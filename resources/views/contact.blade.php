@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="max-w-3xl mx-auto py-16">

    <h1 class="text-4xl font-bold mb-4 text-center">Contact Us</h1>

    @if(session('success'))
        <p class="text-green-600 text-center mb-4">{{ session('success') }}</p>
    @endif

    <form action="{{ route('contact.send') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold">Your Name</label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Your Email</label>
            <input type="email" name="email" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Message</label>
            <textarea name="message" rows="5" class="w-full border px-3 py-2 rounded" required></textarea>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Send Message
        </button>
    </form>

</div>
@endsection
