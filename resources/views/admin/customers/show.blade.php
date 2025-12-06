@extends('layouts.admin')


@section('title', 'Customer Details')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold text-gray-700 mb-6">Customer Details</h1>

    <div class="space-y-4">
        <p><strong>Name:</strong> {{ $customer->name }}</p>
        <p><strong>Email:</strong> {{ $customer->email }}</p>
        <p><strong>Registered:</strong> {{ $customer->created_at->format('Y-m-d') }}</p>
    </div>

    <div class="flex gap-3 mt-6">
        <a href="{{ route('admin.customers.index') }}" 
            class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm">
            ← Back
        </a>

        <a href="{{ route('admin.customers.show', $customer->id) }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm">
            ✏️ Edit
        </a>
    </div>
</div>
@endsection
