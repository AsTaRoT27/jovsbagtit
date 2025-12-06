<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>@yield('title', 'Music Shop')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if(localStorage.getItem('theme') === 'dark'){
            document.documentElement.classList.add('dark');
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-200 min-h-screen flex flex-col">

<header class="w-full bg-white dark:bg-gray-800 shadow-md fixed top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="text-xl font-bold text-blue-600 whitespace-nowrap">
            🎵 Music Shop
        </a>

        <!-- Desktop Navbar -->
        <nav class="hidden md:flex gap-6 font-medium items-center">
            <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
            <a href="{{ route('products.index') }}" class="hover:text-blue-600">Products</a>
            <a href="#categories" class="hover:text-blue-600">Categories</a>
            <a href="{{ route('about') }}" class="hover:text-blue-600">About</a>
            <a href="{{ route('contact') }}" class="hover:text-blue-600">Contact Us</a>

            @auth
                <a href="{{ route('orders.index') }}" class="hover:text-blue-600">Orders</a>
            @endauth
        </nav>

        <!-- Right Side -->
        <div class="flex items-center gap-3">

            <!-- Desktop Search -->
            <div class="hidden md:block relative w-48">
                <input id="productSearch"
                       class="border rounded-lg px-3 py-1 text-sm w-full dark:bg-gray-700 focus:outline-none"
                       placeholder="Search..." autocomplete="off">
                <div id="searchResults"
                     class="absolute left-0 w-full bg-white dark:bg-gray-700 shadow-lg rounded-lg hidden z-50"></div>
            </div>

            <!-- Theme Toggle -->
            <button id="themeToggle"
                    class="px-3 py-1 bg-gray-700 dark:bg-gray-500 text-white rounded">🌙</button>

            <!-- Desktop Profile/Login -->
            @auth
                <div class="hidden md:block relative">
                    <button id="profileButton" class="text-3xl focus:outline-none hover:opacity-80">
                        👤
                    </button>
                    <div id="profileMenu"
                         class="absolute right-0 mt-2 w-32 bg-white dark:bg-gray-700 shadow-lg rounded-lg hidden">

                        <a href="{{ route('profile.show') }}"
                           class="block px-4 py-2 hover:bg-gray-200 dark:hover:bg-gray-600">
                            Profile
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="w-full text-left px-4 py-2 hover:bg-red-200 dark:hover:bg-red-600">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="hidden md:flex gap-3">
                    <a href="{{ route('login') }}" class="text-blue-600 hover:opacity-80">Login</a>
                    <a href="{{ route('register') }}" class="text-blue-600 hover:opacity-80">Register</a>
                </div>
            @endauth

            <!-- Mobile Menu Button -->
            <button id="menuToggle" class="md:hidden text-3xl font-bold ml-2">☰</button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu"
         class="hidden bg-white dark:bg-gray-800 border-t border-gray-300 dark:border-gray-700 px-4 py-3 flex flex-col gap-3">

        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('products.index') }}">Products</a>
        <a href="#categories">Categories</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact Us</a>

        @auth
            <a href="{{ route('orders.index') }}">Orders</a>
        @endauth

        <input id="productSearchMobile"
               class="border rounded-lg px-3 py-2 text-sm dark:bg-gray-700"
               placeholder="Search..." autocomplete="off">
        <div id="searchResultsMobile"
             class="bg-white dark:bg-gray-700 border rounded-lg shadow hidden"></div>

        <hr>

        @auth
            <a href="{{ route('profile.show') }}" class="bg-gray-500 text-white px-3 py-2 rounded-lg">Profile</a>

            <form action="{{ route('logout') }}" method="POST">@csrf
                <button class="w-full bg-red-600 text-white px-3 py-2 rounded-lg">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-blue-600">Login</a>
            <a href="{{ route('register') }}" class="text-blue-600">Register</a>
        @endauth
    </div>
</header>

<!-- CONTENT -->
<main class="flex-1 w-full mt-16">
    <div class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </div>
</main>

<footer class="text-center py-4 bg-white dark:bg-gray-800 shadow mt-4">
    © {{ date('Y') }} Music Shop. All rights reserved.
</footer>

<!-- JS -->
<script>
// Mobile Menu Toggle
document.getElementById("menuToggle").addEventListener("click", () => {
    document.getElementById("mobileMenu").classList.toggle("hidden");
});

// Theme Toggle
document.getElementById("themeToggle").addEventListener("click", () => {
    document.documentElement.classList.toggle("dark");
    localStorage.setItem("theme",
        document.documentElement.classList.contains("dark") ? "dark" : "light");
});

// Live Search Setup
function searchSetup(inputID, resultID) {
    $(inputID).on("keyup", function () {
        const query = this.value.trim();

        if (query.length < 1) {
            $(resultID).addClass("hidden");
            return;
        }

        $.ajax({
            url: "{{ route('products.search') }}",
            method: "GET",
            data: { query },
            success: function (response) {
                $(resultID).html(response).removeClass("hidden");
            }
        });
    });

    $(document).on("click", function (e) {
        if (!$(e.target).closest(inputID).length && !$(e.target).closest(resultID).length) {
            $(resultID).addClass("hidden");
        }
    });
}
searchSetup("#productSearch", "#searchResults");
searchSetup("#productSearchMobile", "#searchResultsMobile");

// PROFILE DROPDOWN SCRIPT
document.addEventListener("click", function (e) {
    const btn = document.getElementById("profileButton");
    const menu = document.getElementById("profileMenu");

    if (btn && btn.contains(e.target)) {
        menu.classList.toggle("hidden");
    } else if (menu && !menu.contains(e.target)) {
        menu.classList.add("hidden");
    }
});
</script>

</body>
</html>
