@extends('layouts.admin')

@section('title', 'Manage Customers')

@section('content')
<div class="mx-auto bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-700">Customers</h1>
    </div>

    <table class="w-full border rounded-lg overflow-hidden">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-4 text-left border-b">Name</th>
                <th class="p-4 text-left border-b">Email</th>
                <th class="p-4 text-left border-b">Registered</th>
                <th class="p-4 text-left border-b">Status</th>
                <th class="p-4 text-center border-b">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($customers as $customer)
                <tr class="border-b hover:bg-gray-100 transition">
                    <td class="p-4 font-medium text-gray-700">{{ $customer->name }}</td>
                    <td class="p-4 text-gray-600">{{ $customer->email }}</td>
                    <td class="p-4 text-gray-600">{{ $customer->created_at->format('M d, Y') }}</td>
                    <td class="p-4 text-gray-600">
                        @if($customer->is_active)
                            <span class="text-green-600 font-semibold">Active</span>
                        @else
                            <span class="text-red-600 font-semibold">Deactivated</span>
                        @endif
                    </td>

                    <td class="p-4 text-center">
                        <div class="flex justify-center items-center gap-2">

                            {{-- Activate / Deactivate --}}
                            @if($customer->is_active)
                                <form action="{{ route('admin.customers.deactivate', $customer->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Deactivate this customer account?');">
                                    @csrf
                                    <button class="inline-flex items-center gap-1 bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-md text-xs transition">
                                        ⛔ Deactivate
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.customers.activate', $customer->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Activate this customer account?');">
                                    @csrf
                                    <button class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-md text-xs transition">
                                        ✅ Activate
                                    </button>
                                </form>
                            @endif

                            {{-- DELETE BUTTON --}}
                            <form action="{{ route('admin.customers.delete', $customer->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to DELETE this customer? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-xs transition">
                                    🗑️ Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
