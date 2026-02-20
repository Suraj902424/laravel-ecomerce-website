<!DOCTYPE html>
<html>
<head>
    <title>Order #{{ $order->id }} - Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; padding: 30px; }
        .header { text-align: center; border-bottom: 3px solid #007bff; padding-bottom: 20px; margin-bottom: 30px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }
        .info-card { padding: 20px; border: 1px solid #dee2e6; border-radius: 8px; background: #f8f9fa; }
        .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .items-table th, .items-table td { padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6; }
        .items-table th { background: #007bff; color: white; }
        .total { font-size: 18px; font-weight: bold; color: #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Order Invoice #{{ $order->id }}</h1>
            <p>Date: {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>

        <div class="info-grid">
            <div class="info-card">
                <h4>Bill To:</h4>
                <p><strong>{{ $order->first_name }} {{ $order->last_name }}</strong></p>
                <p>{{ $order->email }} | {{ $order->phone }}</p>
                <p>{{ $order->address }}, {{ $order->city }}</p>
            </div>
            <div class="info-card">
                <h4>Order Summary:</h4>
                <p>Status: <span style="color: {{ $order->status == 'delivered' ? '#28a745' : '#ffc107' }}">{{ ucfirst($order->status) }}</span></p>
                <p>Payment: {{ ucfirst($order->payment_status) }}</p>
                <p>Total Items: {{ $orderItems->sum('qty') }}</p>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orderItems as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>${{ number_format($item->price * $item->qty, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="text-align: right; margin-top: 30px;">
            <div>Subtotal: ${{ number_format($order->subtotal, 2) }}</div>
            <div>Shipping: ${{ number_format($order->shipping, 2) }}</div>
            @if($order->discount)
            <div style="color: red;">Discount: -${{ number_format($order->discount, 2) }}</div>
            @endif
            <div class="total">Grand Total: ${{ number_format($order->grand_total, 2) }}</div>
        </div>
    </div>
</body>
</html>
