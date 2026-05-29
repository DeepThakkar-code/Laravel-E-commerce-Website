<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UPI Payment</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- HEADER -->
<header class="bg-white shadow p-4 text-center font-bold text-xl">
    Secure UPI Payment
</header>

<div class="max-w-4xl mx-auto mt-10 grid md:grid-cols-2 gap-8">

    <!-- LEFT -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h2 class="text-xl font-bold mb-5">UPI Payment</h2>

        <div class="flex items-center gap-3 border p-4 rounded-xl border-purple-400 bg-purple-50">
            <input type="radio" checked>
            <div>
                <p class="font-medium">UPI</p>
                <p class="text-sm text-gray-500">Google Pay / PhonePe / Paytm</p>
            </div>
        </div>

        <!-- QR SHOW DIRECT -->
        <div class="mt-6 text-center">
            <p class="font-semibold mb-2">Scan & Pay</p>

            <img 
            src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=test@upi&pn=Demo&am={{ $order->total_amount }}"
            class="mx-auto mb-3">

            <p class="text-sm text-gray-500">UPI ID: test@upi</p>
            <p class="font-semibold">Amount: ₹{{ $order->total_amount }}</p>
        </div>

    </div>

    <!-- RIGHT -->
    <div class="bg-white p-6 rounded-2xl shadow">

        <h2 class="text-xl font-bold mb-5">Order Summary</h2>

        <div class="space-y-2 mb-4 text-sm">
            <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
            <p><strong>Status:</strong> {{ $order->order_status }}</p>
            <p><strong>Date:</strong> {{ $order->order_date }}</p>
        </div>

        <div class="border-t pt-4">
            <div class="flex justify-between text-lg font-bold">
                <span>Total Amount</span>
                <span class="text-green-600">₹{{ $order->total_amount }}</span>
            </div>
        </div>

        <!-- FORM SUBMIT (NO JS) -->
        <form action="/payment-success" method="POST">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->order_id }}">

            <button type="submit"
                class="w-full mt-6 bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-semibold">
                I Have Paid
            </button>
        </form>

    </div>

</div>

</body>
</html>php 