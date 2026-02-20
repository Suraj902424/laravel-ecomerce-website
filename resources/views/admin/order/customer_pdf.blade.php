<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Details - #{{ $order->id }}</title>
    <style>
        body { 
            font-family: 'DejaVu Sans', sans-serif; /* Rupee symbol ke liye zaroori hai */
            font-size: 14px; 
            color: #333; 
            line-height: 1.6;
            margin: 0;
            padding: 20px;
        }
        .header { 
            text-align: center; 
            border-bottom: 2px solid #28a745; 
            padding-bottom: 10px; 
            margin-bottom: 20px; 
        }
        .header h1 { margin: 0; color: #28a745; font-size: 24px; }
        
        .section-title { 
            background: #f4f4f4; 
            padding: 5px 10px; 
            font-weight: bold; 
            border-left: 4px solid #007bff; 
            margin: 20px 0 10px 0;
        }

        .table { width: 100%; border-collapse: collapse; }
        .table td { padding: 8px; border: 1px solid #ddd; vertical-align: top; }
        .label { font-weight: bold; width: 30%; background: #fafafa; }

        .total-section { 
            margin-top: 30px; 
            text-align: right; 
        }
        .total-table { width: 40%; margin-left: auto; border-collapse: collapse; }
        .total-table td { padding: 8px; border: 1px solid #ddd; }
        .grand-total { font-size: 18px; font-weight: bold; background: #28a745; color: #fff; }

        .footer { text-align: center; margin-top: 50px; font-size: 12px; color: #777; border-top: 1px solid #ccc; padding-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>ORDER INVOICE</h1>
        <p>Order ID: #{{ $order->id }} | Date: {{ $order->created_at->format('d-m-Y') }}</p>
    </div>

    <div class="section-title">CUSTOMER INFORMATION</div>
    <table class="table">
        <tr>
            <td class="label">Name</td>
            <td>{{ $order->first_name }} {{ $order->last_name }}</td>
        </tr>
        <tr>
            <td class="label">Contact</td>
            <td>{{ $order->email }} <br> {{ $order->phone }}</td>
        </tr>
        <tr>
            <td class="label">Shipping Address</td>
            <td>
                {{ $order->address }}<br>
                {{ $order->city }}, {{ $order->state }} - {{ $order->zip }}
            </td>
        </tr>
    </table>

    <div class="section-title">PAYMENT SUMMARY</div>
    <table class="total-table">
        <tr>
            <td>Subtotal</td>
            <td>₹{{ number_format($order->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>Shipping</td>
            <td>₹{{ number_format($order->shipping, 2) }}</td>
        </tr>
        <tr>
            <td>Discount</td>
            <td>-₹{{ number_format($order->discount ?? 0, 2) }}</td>
        </tr>
        <tr class="grand-total">
            <td>Grand Total</td>
            <td>₹{{ number_format($order->grand_total, 2) }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Thank you for your order!</p>
        <p><strong>{{ config('app.name') }}</strong> | Muzaffarnagar, UP</p>
    </div>

</body>
</html>