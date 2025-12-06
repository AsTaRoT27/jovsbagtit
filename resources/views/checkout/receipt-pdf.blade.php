<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Receipt</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>Order Receipt</h2>
<p><strong>Name:</strong> {{ $order->name }}</p>
<p><strong>Email:</strong> {{ $order->email }}</p>
<p><strong>Address:</strong> {{ $order->address }}</p>
<p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
<p><strong>Status:</strong> {{ $order->status }}</p>

<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>₱{{ number_format($item->price, 2) }}</td>
            <td>{{ $item->qty }}</td>
            <td>₱{{ number_format($item->subtotal, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3 style="text-align:right;">Total: ₱{{ number_format($order->total, 2) }}</h3>

</body>
</html>
