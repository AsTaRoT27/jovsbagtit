@extends('layouts.admin') <!-- or whichever layout -->
@section('content')
<div class="p-4">
    <h1 class="text-xl mb-4">Search results for "{{ $q }}"</h1>

    <h2 class="font-semibold">Products</h2>
    @forelse($products as $p)
        <div><a href="{{ route('admin.products.show', $p->id) }}">{{ $p->name }}</a></div>
    @empty
        <div class="text-sm text-gray-500">No products found</div>
    @endforelse

    <h2 class="font-semibold mt-4">Orders</h2>
    @forelse($orders as $o)
        <div><a href="{{ route('admin.orders.show', $o->id) }}">Order #{{ $o->id }} - {{ $o->status }}</a></div>
    @empty
        <div class="text-sm text-gray-500">No orders found</div>
    @endforelse

    <h2 class="font-semibold mt-4">Customers</h2>
    @forelse($customers as $c)
        <div><a href="{{ route('admin.customers.show', $c->id) }}">{{ $c->name }} ({{ $c->email }})</a></div>
    @empty
        <div class="text-sm text-gray-500">No customers found</div>
    @endforelse
</div>
@endsection
