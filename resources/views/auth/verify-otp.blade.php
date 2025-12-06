@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <h2 class="text-xl font-bold mb-4 text-center">Verify Your Email</h2>

    @if ($errors->any())
        <div class="p-3 bg-red-100 text-red-700 mb-3 rounded">
            {{ $errors->first() }}
        </div>
    @endif

    @if(session('success'))
        <div class="p-3 bg-green-100 text-green-700 mb-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verify.otp') }}">
        @csrf

        <div class="mb-3">
            <label class="font-medium">Enter OTP</label>
            <input type="text" name="otp" class="border p-2 w-full rounded" required>
        </div>

        <button class="w-full bg-blue-500 text-white py-2 rounded">
            Verify
        </button>
    </form>

    <form method="POST" action="{{ route('otp.resend') }}" class="mt-3">
        @csrf
        <button class="w-full bg-gray-500 text-white py-2 rounded">
            Resend OTP
        </button>
    </form>
</div>
@endsection
