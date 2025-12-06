<div class="group bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl hover:shadow-2xl transition transform hover:-translate-y-1 cursor-pointer relative">

    <button class="absolute top-3 right-3 bg-white dark:bg-gray-700 rounded-full w-9 h-9 shadow flex justify-center items-center hover:scale-125 transition">
        ❤️
    </button>

    <h3 class="text-lg font-semibold dark:text-white">{{ $name }}</h3>

    <img src="{{ asset($image) }}" class="mt-4 mx-auto w-32 group-hover:scale-110 transition" />

    <div class="flex justify-center mt-4">
        ⭐⭐⭐⭐⭐
        <span class="ml-2 text-sm text-gray-500 dark:text-gray-300">(4.8)</span>
    </div>
</div>
