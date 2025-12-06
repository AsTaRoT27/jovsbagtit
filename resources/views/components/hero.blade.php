<div class="bg-white dark:bg-gray-800 rounded-3xl p-8 md:p-10 shadow-xl grid grid-cols-1 lg:grid-cols-2 gap-10 items-center text-center lg:text-left">

    <div class="space-y-4">
        <span class="text-sm text-gray-500 dark:text-gray-400 block">Music is Classic</span>

        <h2 class="text-3xl md:text-4xl font-bold leading-tight">
            Sequoia Inspiring Musico.
        </h2>

        <p class="text-gray-500 dark:text-gray-300">
            Clear sounds — making your dream music come true
        </p>

        <a href="{{ route('products.index') }}"
           class="inline-flex items-center bg-lime-500 text-black font-semibold px-6 py-3 rounded-full hover:bg-lime-400 transition">
            View All Products →
        </a>
    </div>

    <div class="flex justify-center">
        <img src="{{ asset('images/bg.jpg') }}" 
             class="w-full max-w-xs sm:max-w-sm lg:max-w-md drop-shadow-xl object-contain"
             alt="Featured">
    </div>

</div>
