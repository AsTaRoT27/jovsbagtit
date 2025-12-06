@foreach ($products as $product)
<a href="{{ route('products.show', $product->slug) }}"
   class="flex items-center gap-3 p-2 hover:bg-gray-100 dark:hover:bg-gray-600 border-b">

    <img src="{{ asset('storage/' . $product->image) }}"
         class="w-10 h-10 rounded object-cover">

    <span>{{ $product->name }}</span>
</a>
@endforeach
