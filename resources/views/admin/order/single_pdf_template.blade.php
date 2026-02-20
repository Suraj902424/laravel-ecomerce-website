<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Invoice - #{{ $order->id }}</title>
    <style>
        body { 
            font-family: 'DejaVu Sans', sans-serif; 
            font-size: 13px; color: #333; line-height: 1.5; margin: 0; padding: 10px;
        }
        .container { border: 1px solid #ddd; padding: 20px; border-radius: 8px; }
        
        /* Header */
        .header { border-bottom: 2px solid #222; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #000; font-size: 22px; text-transform: uppercase; }
        
        /* Layout Grid using Tables for PDF Compatibility */
        .table-layout { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-layout td { width: 50%; vertical-align: top; padding: 5px; }

        /* Information Tables */
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .info-table th, .info-table td { 
            padding: 8px; border: 1px solid #eee; text-align: left; 
        }
        .info-table th { background-color: #f9f9f9; font-weight: bold; width: 35%; color: #555; }

        /* Status Badges */
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .bg-success { background: #d4edda; color: #155724; }
        .bg-warning { background: #fff3cd; color: #856404; }

        /* Summary Box */
        .summary-box { float: right; width: 40%; margin-top: 10px; }
        .summary-row { padding: 6px 0; border-bottom: 1px solid #eee; }
        .total-row { font-size: 16px; font-weight: bold; color: #000; border-top: 2px solid #222; padding-top: 8px; margin-top: 5px; }

        .footer { text-align: center; margin-top: 50px; font-size: 11px; color: #777; clear: both; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Order Invoice</h1>
        <p>Order ID: <strong>#{{ $order->id }}</strong> | Date: {{ $order->created_at->format('d M Y, h:i A') }}</p>
    </div>

    <table class="table-layout">
        <tr>
            <td>
                <h4 style="margin-bottom: 10px;">Customer Details</h4>
                <table class="info-table">
                    <tr><th>Name</th><td>{{ $order->first_name }} {{ $order->last_name }}</td></tr>
                    <tr><th>Email</th><td>{{ $order->email }}</td></tr>
                    <tr><th>Phone</th><td>{{ $order->phone }}</td></tr>
                    <tr><th>User ID</th><td>#{{ $order->user_id }}</td></tr>
                </table>
            </td>
            <td>
                <h4 style="margin-bottom: 10px;">Shipping Address</h4>
                <table class="info-table">
                    <tr><th>Address</th><td>{{ $order->address }} @if($order->apartment), {{ $order->apartment }} @endif</td></tr>
                    <tr><th>City</th><td>{{ $order->city }}</td></tr>
                    <tr><th>State & Zip</th><td>{{ $order->state }} - <strong>{{ $order->zip }}</strong></td></tr>
                    <tr><th>Country ID</th><td>{{ $order->country_id }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <h4 style="margin-bottom: 10px;">Order & Payment Status</h4>
    <table class="info-table">
        <tr>
            <th>Order Status</th>
            <td><span class="badge {{ $order->status == 'delivered' ? 'bg-success' : 'bg-warning' }}">{{ strtoupper($order->status) }}</span></td>
            <th>Payment Method</th>
            <td>{{ strtoupper($order->payment_method ?? 'N/A') }}</td>
        </tr>
        <tr>
            <th>Payment Status</th>
            <td><span class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-warning' }}">{{ strtoupper($order->payment_status) }}</span></td>
            <th>Order Step</th>
            <td>{{ strtoupper($order->order_status) }}</td>
        </tr>
    </table>

    @if($order->note)
    <div style="margin-top: 15px; padding: 10px; background: #fcfcfc; border: 1px dashed #ddd;">
        <strong>Order Note:</strong> {{ $order->note }}
    </div>
    @endif

    <div class="summary-box">
        <div class="summary-row">Subtotal: <span style="float:right">₹{{ number_format($order->subtotal, 2) }}</span></div>
        <div class="summary-row">Shipping: <span style="float:right">₹{{ number_format($order->shipping, 2) }}</span></div>
        @if($order->discount > 0)
        <div class="summary-row">Discount ({{ $order->coupen_code }}): <span style="float:right">-₹{{ number_format($order->discount, 2) }}</span></div>
        @endif
        <div class="total-row">Grand Total: <span style="float:right">₹{{ number_format($order->grand_total, 2) }}</span></div>
    </div>

    <div style="clear: both;"></div>

    <div class="footer">
        <p>Thank you for shopping with <strong>{{ config('app.name') }}</strong></p>
        <p>Last Updated: {{ $order->updated_at->format('d-m-Y H:i') }}</p>
    </div>
</div>

</body>
</html>