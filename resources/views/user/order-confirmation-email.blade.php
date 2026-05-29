<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice - MyStore</title>
</head>

<body style="margin:0; padding:0; background:#f1f3f6; font-family:Arial, sans-serif;">

<div style="max-width:700px; margin:20px auto; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1);">

    <!-- Header -->
    <div style="background:#2874f0; color:#fff; padding:15px 20px;">
        <h2 style="margin:0;">MyStore</h2>
        <p style="margin:0; font-size:14px;">Invoice</p>
    </div>

    <!-- Customer Info -->
    <div style="padding:20px;">
        <p style="margin:0; font-size:16px;"><strong>Hello, {{ $name }}</strong></p>
        <p style="margin:5px 0 0; color:#555;">Your order has been placed successfully 🎉</p>
    </div>

    <!-- Order Info -->
    <div style="padding:0 20px 20px;">
        <table style="width:100%; font-size:14px;">
            <tr>
                <td><strong>Order ID:</strong></td>
                <td>{{ $order_id }}</td>
            </tr>
            <tr>
                <td><strong>Date:</strong></td>
                <td>{{ date('d M Y') }}</td>
            </tr>
        </table>
    </div>

    <!-- Divider -->
    <div style="height:1px; background:#eee;"></div>

    <!-- Order Table -->
    <div style="padding:20px;">
        <h3 style="margin-bottom:10px;">Order Details</h3>

        <table style="width:100%; border-collapse:collapse; font-size:14px;">
            <thead>
                <tr style="background:#f5f5f5;">
                    <th style="padding:10px; text-align:left;">Product</th>
                    <th style="padding:10px; text-align:center;">Qty</th>
                    <th style="padding:10px; text-align:center;">Price</th>
                    <th style="padding:10px; text-align:center;">Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $item)
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:10px;">{{ $item['name'] }}</td>
                    <td style="padding:10px; text-align:center;">{{ $item['qty'] }}</td>
                    <td style="padding:10px; text-align:center;">₹{{ $item['price'] }}</td>
                    <td style="padding:10px; text-align:center;">
                        ₹{{ $item['price'] * $item['qty'] }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total -->
        <div style="margin-top:20px; text-align:right;">
            <p style="font-size:16px; margin:0;"><strong>Total Amount</strong></p>
            <h2 style="color:#388e3c; margin:5px 0;">₹{{ $total }}</h2>
        </div>
    </div>

    <!-- Divider -->
    <div style="height:1px; background:#eee;"></div>

    <!-- Footer -->
    <div style="padding:20px; font-size:14px; color:#555;">
        <p>We will notify you once your order is shipped.</p>

        <p style="margin-top:15px;">
            Thanks,<br>
            <strong>MyStore Team</strong>
        </p>
    </div>

</div>

</body>
</html>