<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Product Details</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

</head>

<body class="bg-gray-100">

  @include('user.header')

  <main class="max-w-7xl mx-auto px-4 py-8">

    <div class="grid lg:grid-cols-2 gap-12 bg-white p-8 rounded-2xl shadow-md">

      <!-- LEFT: IMAGE -->
      <div class="flex gap-4">

        <!-- THUMBNAILS -->
        <div class="flex flex-col gap-3">
          @for($i = 0; $i < 4; $i++)
            <img src="{{ asset('uploads/products/' . $product->product_image) }}"
              class="w-16 h-16 object-cover rounded-lg border hover:border-blue-500 cursor-pointer hover:scale-105 transition">
          @endfor
        </div>

        <!-- MAIN IMAGE -->
        <div class="flex-1">
          <div class="bg-gray-50 rounded-xl p-4 border overflow-hidden">
            <img src="{{ asset('uploads/products/' . $product->product_image) }}"
              class="w-full h-[420px] object-contain hover:scale-110 transition duration-500">
          </div>
        </div>

      </div>

      <!-- RIGHT: DETAILS -->
      <div class="flex flex-col justify-between">

        <div>

          <!-- TITLE -->
          <h1 class="text-3xl font-semibold text-gray-800 leading-snug">
            {{ $product->product_name }}
          </h1>

          <!-- RATING -->
          <div class="mt-3 flex items-center gap-2">
            <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">
              4.5 ★
            </span>
            <span class="text-gray-500 text-sm">
              (2,145 ratings)
            </span>
          </div>

          <!-- PRICE -->
          <div class="mt-6 flex items-center gap-4">
            <span class="text-3xl font-bold text-gray-900">
              ₹{{ number_format($product->product_price) }}
            </span>
            <span class="text-gray-400 line-through">
              ₹{{ number_format($product->product_price + 1000) }}
            </span>
            <span class="text-green-600 font-semibold text-sm">
              30% off
            </span>
          </div>

          <!-- DESCRIPTION -->
          <p class="mt-6 text-gray-600 text-sm leading-relaxed">
            {{ $product->product_description }}
          </p>

          <!-- OFFERS -->
          <div class="mt-6 bg-gray-50 p-4 rounded-xl border">
            <h3 class="font-semibold text-gray-700 mb-2">Available Offers</h3>
            <ul class="text-sm text-gray-600 space-y-1">
              <li>✔ 10% Instant Discount on Cards</li>
              <li>✔ No Cost EMI Available</li>
              <li>✔ Free Delivery</li>
            </ul>
          </div>

          <!-- DELIVERY INFO -->
          <div class="mt-6 text-sm text-gray-600 space-y-2 border-t pt-4">
            <p>🚚 Free Delivery (3-5 days)</p>
            <p>🔁 7 Days Replacement</p>
            <p>🔒 Secure Payment</p>
          </div>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="mt-8 flex items-center gap-4 sticky bottom-0 bg-white pt-4">

          <!-- WISHLIST -->
          <form action="{{ url('/add-to-wishlist-process', $product->product_id) }}" method="POST">
            @csrf
            <button type="submit" class="h-12 w-12 flex items-center justify-center border border-gray-300 rounded-lg 
             hover:bg-red-50 hover:border-red-400 hover:text-red-500 transition">
              <i class="fa-regular fa-heart text-lg"></i>
            </button>
          </form>

          <!-- ADD TO CART -->
          <form action="{{ url('/add-to-cart-process', $product->product_id) }}" method="POST" class="flex-1">
            @csrf
            <button type="submit" class="w-full h-12 bg-yellow-400 hover:bg-yellow-500 text-black font-semibold 
             rounded-lg shadow-sm flex items-center justify-center gap-2 transition">
              <i class="fa fa-cart-plus"></i>
              Add to Cart
            </button>
          </form>

          <!-- BUY NOW -->
            <form action="{{ url('/buynowprocess', $product->product_id) }}" method="POST" class="flex-1">
              @csrf
              <button type="submit" class="w-full h-12 bg-orange-500 hover:bg-orange-600 text-white font-semibold 
              rounded-lg shadow-sm flex items-center justify-center gap-2 transition">
                <i class="fa fa-bolt"></i>
                Buy Now
              </button>
            </form>

        </div>

      </div>
    </div>

    <!-- RELATED PRODUCTS -->
    <div class="mt-14">

      <h2 class="text-xl font-semibold text-gray-800 mb-6">
        You might also like
      </h2>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

        @foreach($relatedProducts as $item)
          <div class="bg-white p-4 rounded-xl shadow-sm hover:shadow-lg transition group">

            <div class="bg-gray-50 p-3 rounded-lg overflow-hidden">
              <img src="{{ asset('uploads/products/' . $item->product_image) }}"
                class="w-full h-36 object-contain group-hover:scale-110 transition duration-300">
            </div>

            <h3 class="mt-3 text-sm font-medium text-gray-800 line-clamp-2">
              {{ $item->product_name }}
            </h3>

            <p class="text-green-600 font-semibold mt-1">
              ₹{{ number_format($item->product_price) }}
            </p>

            <a href="{{ url('/show/product/' . $item->product_id) }}"
              class="mt-3 block text-center border py-2 rounded-lg text-xs hover:bg-gray-100 transition">
              View Details
            </a>

          </div>
        @endforeach

      </div>

    </div>

  </main>

  @include('user.footer')

</body>

</html