@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<div class="bg-white p-6 rounded shadow max-w-xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">My Profile</h2>
    <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
</div>
@endsection
