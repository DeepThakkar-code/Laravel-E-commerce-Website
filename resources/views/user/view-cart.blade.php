<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    @include('user.header')

    @php $total = 0; @endphp

    <div class="max-w-7xl mx-auto mt-10 px-4 grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        <!-- LEFT: CART ITEMS -->
        <div class="lg:col-span-2 space-y-5">

            @forelse($cartproduct as $product)

                @php
                    $itemTotal = $product->price * $product->qty;
                    $total += $itemTotal;
                @endphp

                <!-- Product Card -->
                <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition flex flex-col sm:flex-row gap-5">

                    <!-- Image -->
                    <div class="w-full sm:w-32 h-40 sm:h-32 flex-shrink-0">
                        <img src="{{ asset('uploads/products/' . $product->product_image) }}"
                            class="w-full h-full object-cover rounded-lg">
                    </div>

                    <!-- Details -->
                    <div class="flex-1 flex flex-col justify-between">

                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">
                                {{ $product->product_name }}
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                Seller: MyStore
                            </p>

                            <!-- Price -->
                            <div class="mt-2">
                                <span class="text-xl font-bold text-green-600">
                                    ₹{{ $product->price }}
                                </span>
                            </div>
                        </div>

                        <!-- Bottom Section -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mt-4 gap-3">

                            <!-- Quantity -->
                            <div class="flex items-center border rounded-lg overflow-hidden w-fit">

                                <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200">-</button>

                                <span class="px-4 py-1 bg-white">
                                    {{ $product->qty }}
                                </span>

                                <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200">+</button>

                            </div>

                            <!-- Actions -->
                            <div class="flex gap-5 text-sm font-medium">
                                <a href="{{ url('cart/delete/' . $product->cart_id) }}"
                                    onclick="return confirm('Are you sure you want to remove this item from cart?')"
                                    class="text-red-500 hover:underline">
                                    REMOVE
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            @empty
                <div class="bg-white p-10 rounded-xl shadow text-center text-gray-400">
                    🛍️ Your cart is empty
                </div>
            @endforelse

        </div>

        <!-- RIGHT: PRICE DETAILS (STICKY) -->
        <div class="bg-white p-6 rounded-xl shadow-sm sticky top-24">

            <h2 class="text-lg font-semibold border-b pb-3 mb-4 text-gray-700">
                PRICE DETAILS
            </h2>

            <div class="space-y-3 text-sm">

                <div class="flex justify-between">
                    <span>Price ({{ count($cartproduct) }} items)</span>
                    <span>₹{{ $total }}</span>
                </div>

                <div class="flex justify-between">
                    <span>Discount</span>
                    <span class="text-green-600">− ₹0</span>
                </div>

                <div class="flex justify-between">
                    <span>Delivery Charges</span>
                    <span class="text-green-600">FREE</span>
                </div>

                <hr>

                <div class="flex justify-between font-bold text-lg">
                    <span>Total Amount</span>
                    <span class="text-green-600">₹{{ $total }}</span>
                </div>

            </div>

            <!-- Checkout Button -->
            <a href="{{ url('/placeorder') }}"
                class="block w-full mt-6 bg-yellow-400 hover:bg-yellow-500 text-black font-semibold py-3 rounded-lg shadow-md text-center">
                PLACE ORDER
                </a>

        </div>

    </div>

</body>

</html>