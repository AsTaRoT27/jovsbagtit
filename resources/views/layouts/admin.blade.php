<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen font-sans">

    <!-- Top Navbar -->
    <header class="bg-gray-900 text-white shadow-lg border-b border-gray-700">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- Brand + Navigation -->
            <div class="flex items-center gap-10">

                <!-- Brand -->
                <div class="text-3xl font-extrabold tracking-tight select-none">
                    <span class="text-yellow-400">A</span>DMIN
                </div>

                <!-- Nav Links -->
                <nav class="flex items-center gap-2">

                    @php
                        function navClass($active) {
                            return $active
                                ? 'bg-gray-800 text-yellow-400'
                                : 'hover:bg-gray-800 hover:text-yellow-300 text-gray-300';
                        }
                    @endphp

                    <a href="{{ route('admin.dashboard') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition {{ navClass(request()->routeIs('admin.dashboard')) }}">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition {{ navClass(request()->routeIs('admin.products.*')) }}">
                        Products
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition {{ navClass(request()->routeIs('admin.orders.*')) }}">
                        Orders
                    </a>

                    <a href="{{ route('admin.customers.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition {{ navClass(request()->routeIs('admin.customers.*')) }}">
                        Customers
                    </a>
                    <li>
    <a href="{{ route('admin.messages.index') }}"
       class="block px-4 py-2 hover:bg-gray-200 rounded">
        Messages
    </a>
</li>

                </nav>

            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-6">

                <!-- Search Bar -->
                <div class="relative">
                    <input id="admin-search-input" name="q" type="text"
                        class="bg-gray-800 border border-gray-700 px-4 py-2 text-sm w-64 rounded-lg 
                        placeholder-gray-400 focus:ring-2 focus:ring-yellow-500 transition"
                        placeholder="Search anything..." autocomplete="off"
                        />

                    <!-- Search Results Dropdown -->
                    <div id="search-results"
                        class="absolute right-0 mt-2 w-80 bg-white text-black rounded-xl shadow-2xl hidden max-h-96 overflow-auto border border-gray-200">
                    </div>
                </div>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        class="bg-red-600 hover:bg-red-700 active:scale-95 transition text-sm px-4 py-2 rounded-lg font-medium">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </header>


    <!-- Main Content -->
    <main class="p-8 max-w-7xl mx-auto">
        @yield('content')
    </main>


    <!-- Search Script -->
    <script>
    (() => {
        const input = document.getElementById('admin-search-input');
        const resultsBox = document.getElementById('search-results');
        const route = '{{ route("admin.search") }}';

        function debounce(fn, delay = 250) {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => fn(...args), delay);
            };
        }

        function clearResults() {
            resultsBox.innerHTML = '';
            resultsBox.classList.add('hidden');
        }

        function renderResults(data) {
            let html = '';
            const { products, orders, customers } = data;

            if ((!products?.length) && (!orders?.length) && (!customers?.length)) {
                html = `<div class="px-4 py-3 text-sm text-gray-600">No results found</div>`;
            } else {

                if (products?.length) {
                    html += `<div class="px-4 py-2 font-bold text-gray-700 border-b bg-gray-50">Products</div>`;
                    products.forEach(p => html += `
                        <a href="/admin/products/${p.id}" 
                           class="block px-4 py-2 hover:bg-gray-100 transition">
                           ${p.name}
                        </a>`);
                }

                if (orders?.length) {
                    html += `<div class="px-4 py-2 font-bold text-gray-700 border-y bg-gray-50">Orders</div>`;
                    orders.forEach(o => html += `
                        <a href="/admin/orders/${o.id}" 
                           class="block px-4 py-2 hover:bg-gray-100 transition">
                           Order #${o.id} — ${o.status}
                        </a>`);
                }

                if (customers?.length) {
                    html += `<div class="px-4 py-2 font-bold text-gray-700 border-t bg-gray-50">Customers</div>`;
                    customers.forEach(c => html += `
                        <a href="/admin/customers/${c.id}" 
                           class="block px-4 py-2 hover:bg-gray-100 transition">
                           ${c.name} (${c.email})
                        </a>`);
                }
            }

            resultsBox.innerHTML = html;
            resultsBox.classList.remove('hidden');
        }

        async function searchHandler(query) {
            if (!query) return clearResults();

            const res = await fetch(`${route}?q=${encodeURIComponent(query)}`, {
                headers: { 'Accept': 'application/json' }
            });

            if (!res.ok) return clearResults();
            renderResults(await res.json());
        }

        input.addEventListener('input', debounce(e => searchHandler(e.target.value.trim())));
        document.addEventListener('click', e => {
            if (!resultsBox.contains(e.target) && e.target !== input) clearResults();
        });
    })();
    </script>

</body>
</html>
