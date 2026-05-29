<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Checkout - MyStore</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

  <!-- HEADER -->
  <header class="bg-white shadow p-4 text-center font-bold text-xl">
    MyStore Checkout
  </header>

  <main class="max-w-7xl mx-auto px-4 py-10">

    <h1 class="text-3xl font-bold text-gray-800 mb-8">
      Checkout
    </h1>

    <!-- FORM START -->
    <form action="/placeorderprocess" method="POST">
      @csrf

      <div class="grid lg:grid-cols-3 gap-10">

        <!-- LEFT: SHIPPING -->
        <div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-sm border">

          <h2 class="text-xl font-semibold mb-6 text-gray-800">
            Shipping Details
          </h2>

          <div class="space-y-5">

            <div class="grid md:grid-cols-2 gap-5">
              <input type="text" name="name" placeholder="Full Name" required
                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400">

              <input type="text" name="phone" placeholder="Phone Number" required
                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400">
            </div>

            <input type="email" name="email" placeholder="Email Address" required
              class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400">

            <textarea name="address" rows="3" placeholder="Full Address" required
              class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400"></textarea>

            <div class="grid md:grid-cols-2 gap-5">
              <input type="text" name="city" placeholder="City" required
                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400">

              <input type="text" name="pincode" placeholder="Pincode" required
                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400">
            </div>

          </div>
        </div>

        <!-- RIGHT: SUMMARY -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border h-fit">

          <h2 class="text-xl font-semibold mb-6 text-gray-800">
            Order Summary
          </h2>

          @php
            $subtotal = 0;
          @endphp

          <!-- PRODUCTS -->
          <div class="space-y-4">

            @foreach($fetchp as $product)

              @php
                $subtotal += $product->product_price;
              @endphp

              <div class="flex gap-4 items-center border-b pb-4">

                <img src="{{ asset('uploads/products/' . $product->product_image) }}"
                  class="w-12 h-12 object-cover rounded">

                <div class="flex-1">
                  <h3 class="text-sm font-medium">{{ $product->product_name }}</h3>
                  <p class="text-xs text-gray-500">Qty: 1</p>
                </div>

                <p class="text-sm font-semibold text-green-600">
                  ₹{{ $product->product_price }}
                </p>

              </div>

            @endforeach

          </div>

          <!-- TOTAL -->
          <div class="mt-6 border-t pt-5 space-y-3 text-sm">

            <div class="flex justify-between">
              <span>Subtotal</span>
              <span>₹{{ $subtotal }}</span>
            </div>

            <div class="flex justify-between">
              <span>Shipping</span>
              <span class="text-green-600">Free</span>
            </div>

            <div class="flex justify-between text-lg font-bold border-t pt-3">
              <span>Total</span>
              <span>₹{{ $subtotal }}</span>
            </div>

          </div>

          <!-- PAYMENT -->
          <div class="mt-6">
            <h3 class="font-semibold mb-4 text-gray-800 text-lg">
              Payment Method
            </h3>

            <!-- COD -->
            <label
              class="flex items-center justify-between border rounded-xl p-4 mb-3 cursor-pointer hover:border-orange-400 transition">

              <div class="flex items-center gap-3">
                <input type="radio" name="payment_method" value="cod" checked class="accent-orange-500">

                <div>
                  <p class="font-medium text-gray-800">Cash on Delivery</p>
                  <p class="text-sm text-gray-500">Pay when you receive the order</p>
                </div>
              </div>

              <span class="text-green-600 text-sm font-semibold">Free</span>
            </label>

            <!-- ONLINE -->
            <label
              class="flex items-center justify-between border rounded-xl p-4 cursor-pointer hover:border-orange-400 transition">

              <div class="flex items-center gap-3">
                <input type="radio" name="payment_method" value="online" class="accent-orange-500">

                <div>
                  <p class="font-medium text-gray-800">Online Payment</p>
                  <p class="text-sm text-gray-500">UPI / Card / Net Banking</p>
                </div>
              </div>

              <span class="text-blue-600 text-sm font-semibold">Fast</span>
            </label>

          </div>

          <!-- TOTAL HIDDEN -->
          <input type="hidden" name="total" value="{{ $subtotal }}">

          <!-- BUTTON -->
          <button type="submit"
            class="w-full mt-6 bg-[#FB641B] hover:bg-[#e85a17] text-white py-3 rounded-xl font-semibold">
            PLACE ORDER
          </button>

        </div>

      </div>

    </form>

  </main>

</body>

</html>