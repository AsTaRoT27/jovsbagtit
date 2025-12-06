@extends('layouts.app')

@section('title','Register')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-4 text-center">Register</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label class="block mb-1 font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" 
                   class="border p-2 w-full rounded" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="block mb-1 font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" 
                   class="border p-2 w-full rounded" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="block mb-1 font-medium">Password</label>
            <div class="relative">
                <input id="password" type="password" name="password" 
                       class="border p-2 w-full rounded pr-10" required>
                <button type="button" onclick="togglePassword('password', 'eyeIcon1')" 
                        class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-600 hover:text-black">
                    <svg id="eyeIcon1" xmlns="http://www.w3.org/2000/svg" fill="none" 
                         viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 
                              0 8.268 2.943 9.542 7-1.274 4.057-5.064 
                              7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label class="block mb-1 font-medium">Confirm Password</label>
            <div class="relative">
                <input id="password_confirmation" type="password" name="password_confirmation" 
                       class="border p-2 w-full rounded pr-10" required>
                <button type="button" onclick="togglePassword('password_confirmation', 'eyeIcon2')" 
                        class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-600 hover:text-black">
                    <svg id="eyeIcon2" xmlns="http://www.w3.org/2000/svg" fill="none" 
                         viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 
                              0 8.268 2.943 9.542 7-1.274 4.057-5.064 
                              7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
            Register
        </button>
    </form>
</div>

<script>
function togglePassword(inputId, iconId) {
    const field = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (field.type === "password") {
        field.type = "text";
        icon.innerHTML =
        `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 
        0-8.268-2.943-9.542-7a9.965 9.965 0 012.563-4.362M9.88 
        9.88a3 3 0 104.24 4.24"/><path stroke-linecap="round"
        stroke-linejoin="round" stroke-width="2"
        d="M6.1 6.1L17.9 17.9" />`;
    } else {
        field.type = "password";
        icon.innerHTML =
        `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M2.458 12C3.732 7.943 7.523 5 
        12 5c4.478 0 8.268 2.943 9.542 
        7-1.274 4.057-5.064 7-9.542 
        7-4.477 0-8.268-2.943-9.542-7z"/>`;
    }
}
</script>
@endsection
