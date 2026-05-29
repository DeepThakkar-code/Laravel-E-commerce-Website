<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Checkout - MyStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

    <header class="bg-white shadow p-4 text-center font-bold text-xl">
        MyStore Checkout
    </header>

    <main class="max-w-7xl mx-auto px-4 py-10">

        <h1 class="text-3xl font-bold mb-8">Checkout</h1>

        <form action="{{ url('/buynow-place') }}" method="POST">
            @csrf

            <input type="hidden" name="product_id" value="{{ $product->product_id }}">

            <div class="grid lg:grid-cols-3 gap-10">

                <!-- SHIPPING -->
                <div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow border">

                    <h2 class="text-xl font-semibold mb-6">Shipping Details</h2>

                    <input type="text" name="name" placeholder="Full Name" required
                        class="w-full border p-3 mb-4 rounded">
                    <input type="text" name="phone" placeholder="Phone" required class="w-full border p-3 mb-4 rounded">
                    <input type="email" name="email" placeholder="Email" required
                        class="w-full border p-3 mb-4 rounded">
                    <textarea name="address" placeholder="Address" required
                        class="w-full border p-3 mb-4 rounded"></textarea>
                    <input type="text" name="city" placeholder="City" required class="w-full border p-3 mb-4 rounded">
                    <input type="text" name="pincode" placeholder="Pincode" required
                        class="w-full border p-3 mb-4 rounded">

                </div>

                <!-- SUMMARY -->
                <div class="bg-white p-8 rounded-2xl shadow border">

                    <h2 class="text-xl font-semibold mb-6">Order Summary</h2>

                    @php
                        $subtotal = $product->product_price;
                    @endphp

                    <div class="flex gap-4 items-center border-b pb-4">

                        <img src="{{ asset('uploads/products/' . $product->product_image) }}" class="w-12 h-12 rounded">

                        <div class="flex-1">
                            <h3>{{ $product->product_name }}</h3>
                            <p class="text-sm text-gray-500">Qty: 1</p>
                        </div>

                        <p class="text-green-600 font-semibold">₹{{ $product->product_price }}</p>

                    </div>

                    <div class="mt-6">

                        <div class="flex justify-between">
                            <span>Total</span>
                            <span class="font-bold">₹{{ $subtotal }}</span>
                        </div>

                    </div>

                    <!-- PAYMENT -->
                    <div class="mt-6">

                        <label class="block mb-2">
                            <input type="radio" name="payment_method" value="cod" checked> COD
                        </label>

                        <label class="block mb-2">
                            <input type="radio" name="payment_method" value="online"> Online
                        </label>

                    </div>

                    <button type="submit" class="w-full mt-6 bg-orange-500 text-white py-3 rounded">
                        PLACE ORDER
                    </button>

                </div>

            </div>

        </form>

    </main>

</body>

</html>