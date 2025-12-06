@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Product Image Container -->
        <div class="w-full h-[400px] bg-white rounded-lg overflow-hidden flex items-center justify-center">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-contain">
            @else
                <span class="text-gray-400">No Image</span>
            @endif
        </div>

        <div>
            <!-- Product Name -->
            <h1 class="text-3xl font-bold mb-2">{{ $product->name }}</h1>

            <!-- Price in Pesos -->
            <p class="text-xl font-semibold text-green-600 mb-4">
                {{ '₱' . number_format($product->price, 2) }}
            </p>

            <!-- Stock -->
            <p class="text-gray-700 font-medium mb-4">
                Stock: {{ $product->stock }}
            </p>

            <!-- Description -->
            <p class="text-gray-600 mb-6">
                {{ $product->description }}
            </p>

            <!-- Quantity + Buttons -->
            <label class="block text-sm font-medium mb-1">Quantity</label>
            <input type="number" id="qtyInput" name="qty" value="1" 
                   min="1" max="{{ $product->stock }}"
                   class="border px-2 py-1 w-20 rounded mb-4">

            <div class="flex gap-4">
                
                <!-- Add to Cart -->
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="qty" id="cartQty">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Add to Cart
                    </button>
                </form>

                <!-- Buy Now -->
                <form action="{{ route('checkout.buyNow', $product->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="qty" id="buyNowQty">
                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Buy Now
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>

<script>
    const qtyInput = document.getElementById('qtyInput');
    const cartQty = document.getElementById('cartQty');
    const buyNowQty = document.getElementById('buyNowQty');

    function updateQty() {
        cartQty.value = qtyInput.value;
        buyNowQty.value = qtyInput.value;
    }

    qtyInput.addEventListener('input', updateQty);
    updateQty();
</script>
@endsection
