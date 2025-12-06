@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h1 class="text-2xl font-bold mb-4">Checkout</h1>

<form id="checkout-form" action="{{ route('checkout.place') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf

    {{-- Full Name (DB: name) --}}
    <div>
        <label class="block font-bold">Full Name</label>
        <input 
            type="text" 
            name="name" 
            value="{{ auth()->user()->name }}" 
            class="border px-2 py-1 w-full" 
            required
        >
    </div>

    {{-- Email --}}
    <div>
        <label class="block font-bold">Email</label>
        <input 
            type="email" 
            name="email" 
            value="{{ auth()->user()->email }}" 
            class="border px-2 py-1 w-full" 
            required
        >
    </div>

    {{-- Phone --}}
    <div>
        <label class="block font-bold">Phone</label>
        <input 
            type="text" 
            name="phone" 
            value="{{ auth()->user()->phone }}" 
            class="border px-2 py-1 w-full" 
            required
        >
    </div>

    {{-- Address --}}
    <div>
        <label class="block font-bold">Address</label>
        <textarea 
            name="address" 
            class="border px-2 py-1 w-full" 
            required
        >{{ auth()->user()->address }}</textarea>
    </div>

    {{-- City --}}
    <div>
        <label class="block font-bold">City</label>
        <input 
            type="text" 
            name="city" 
            value="{{ auth()->user()->city }}" 
            class="border px-2 py-1 w-full" 
            required
        >
    </div>

    {{-- Postal Code (DB: zipcode) --}}
    <div>
        <label class="block font-bold">Postal Code</label>
        <input 
            type="text" 
            name="zipcode" 
            value="{{ auth()->user()->zipcode }}" 
            class="border px-2 py-1 w-full" 
            required
        >
    </div>

    {{-- Payment Method --}}
    <div>
        <label class="block font-bold">Payment Method</label>
        <select id="payment_method" name="payment_method" class="border px-2 py-1 w-full" required>
            <option value="">-- Select Payment Method --</option>
            <option value="paypal">PayPal</option>
            <option value="cod">Cash on Delivery</option>
        </select>
    </div>

    {{-- Submit --}}
    <div class="text-right mt-4">
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">
            Place Order
        </button>
    </div>
</form>

<script>
document.getElementById('checkout-form').addEventListener('submit', function(e) {
    const paymentMethod = document.getElementById('payment_method').value;

    if (paymentMethod === 'paypal') {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        fetch("{{ route('checkout.place') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.approval_url) {
                window.location.href = data.approval_url;
            } else if (data.error) {
                alert("Error: " + data.error);
            } else {
                console.log(data);
                alert("Something went wrong. Check console.");
            }
        })
        .catch(err => {
            console.error(err);
            alert("AJAX request failed. Check console.");
        });
    }
});
</script>
@endsection
