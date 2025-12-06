{{-- resources/views/checkout/print_receipt.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>Order #{{ $order->id }} Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1, h2, p { margin: 0 0 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        .total { font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Order Receipt #{{ $order->id }}</h1>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Date:</strong> {{ $order->created_at->format('F j, Y') }}</p>

    <h2>Customer Information</h2>
    <p><strong>Name:</strong> {{ $order->name }}</p>
    <p><strong>Email:</strong> {{ $order->email }}</p>
    <p><strong>Phone:</strong> {{ $order->phone ?? 'N/A' }}</p>
    <p><strong>Address:</strong> {{ $order->address }}</p>
    <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>

    <h2>Order Items</h2>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name ?? 'Deleted Product' }}</td>
                <td>{{ $item->qty }}</td>
                <td>{{ '₱' . number_format($item->price, 2) }}</td>
                <td>{{ '₱' . number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Total: ₱{{ number_format($order->items->sum(fn($item) => $item->price * $item->qty), 2) }}</p>

    <script>
        window.print(); // automatically opens the print dialog
    </script>
</body>
</html>
