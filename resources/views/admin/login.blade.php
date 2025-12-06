<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white w-full max-w-md shadow-xl rounded-2xl p-8">

        <h2 class="text-3xl font-extrabold text-center mb-6 tracking-wide">
            Admin Login
        </h2>

        @if(session('error'))
            <p class="text-red-600 text-center mb-4 font-medium">
                {{ session('error') }}
            </p>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <!-- Email -->
            <label class="block mb-2 text-gray-700 font-semibold">Email</label>
            <input
                type="email"
                name="email"
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:outline-none"
            >

            <!-- Password -->
            <label class="block mt-4 mb-2 text-gray-700 font-semibold">Password</label>
            <input
                type="password"
                name="password"
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:outline-none"
            >

            <!-- Button -->
            <button
                type="submit"
                class="w-full mt-6 bg-black text-white py-3 rounded-xl font-semibold text-lg hover:bg-gray-800 transition-all"
            >
                Login
            </button>

        </form>
    </div>

</body>
</html>
