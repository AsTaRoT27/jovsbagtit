@extends('layouts.admin')

@section('title', 'User Messages')

@section('content')
<div class="bg-white p-6 shadow rounded">

    <h2 class="text-2xl font-bold mb-4">User Messages</h2>

    @if($messages->isEmpty())
        <p>No messages yet.</p>
    @else
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Email</th>
                    <th class="p-2 border">Message</th>
                    <th class="p-2 border">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($messages as $msg)
                <tr>
                    <td class="border p-2">{{ $msg->name }}</td>
                    <td class="border p-2">{{ $msg->email }}</td>
                    <td class="border p-2">{{ $msg->message }}</td>
                    <td class="border p-2">{{ $msg->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>
@endsection
