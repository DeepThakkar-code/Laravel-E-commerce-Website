<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Details - MyStore</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800 font-sans">

@include('user.header')

@php
  $total = 0;
@endphp

<!-- HEADER -->
<section class="bg-white shadow-sm py-5">
  <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
    <div>
      <h1 class="text-xl font-bold">Order Details</h1>
      <p class="text-sm text-gray-500">Track your order live</p>
    </div>
    <div class="text-sm text-gray-500">
      Order ID: <span class="font-semibold">{{ $order->order_id ?? '' }}</span>
    </div>
  </div>
</section>

<main class="max-w-6xl mx-auto px-4 py-8 space-y-6">

  <!-- ORDER INFO -->
  <div class="bg-white rounded-xl shadow p-5 flex justify-between items-center">

    <div>
      <p class="text-sm text-gray-500">Order Date</p>
      <p class="font-semibold">{{ $order->order_date ?? '' }}</p>
    </div>

    <div>
      <p class="text-sm text-gray-500">Status</p>
      <span class="px-3 py-1 rounded-full text-xs font-medium
        {{ $order->order_status == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
        {{ $order->order_status }}
      </span>
    </div>

  </div>

  <!-- STEPPER -->
  <div class="bg-white rounded-xl shadow p-5">

    <h2 class="text-lg font-semibold mb-6">Order Tracking</h2>

    <div class="flex items-center justify-between">

      @foreach($steps as $index => $step)

        <div class="flex flex-col items-center w-full">

          <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm
            {{ $index <= $currentIndex ? 'bg-green-500 text-white' : 'bg-gray-300 text-white' }}">
            {{ $index + 1 }}
          </div>

          <p class="text-xs mt-2 capitalize">{{ $step }}</p>

        </div>

        @if(!$loop->last)
          <div class="flex-1 h-1
            {{ $index < $currentIndex ? 'bg-green-500' : 'bg-gray-300' }}">
          </div>
        @endif

      @endforeach

    </div>

  </div>

  <!-- PRODUCTS -->
  <div class="bg-white rounded-xl shadow p-5">

    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Products</h2>

    @foreach($products as $item)

      @php
        $price = $item->product_price ?? 0;
        $name = $item->product_name ?? 'No Name';
        $image = $item->product_image ?? 'default.png';
        $qty = $item->product_qty ?? 1;

        $subtotal = $price * $qty;
        $total += $subtotal;
      @endphp

      <div class="flex items-center justify-between py-4 border-b">

        <!-- LEFT -->
        <div class="flex items-center gap-4">

          <img src="{{ asset('uploads/products/' . $image) }}" 
               class="w-20 h-20 object-cover rounded-lg border">

          <div>
            <h3 class="font-semibold">{{ $name }}</h3>
            <p class="text-sm text-gray-500">Price: ₹{{ $price }}</p>
            <p class="text-sm text-gray-500">Qty: {{ $qty }}</p>
            <p class="text-sm text-gray-500">Subtotal: ₹{{ $subtotal }}</p>
          </div>

        </div>

        <!-- RIGHT -->
        <div class="text-right font-bold text-lg">
          ₹{{ $subtotal }}
        </div>

      </div>

    @endforeach

  </div>

  <!-- TOTAL -->
  <div class="bg-white rounded-xl shadow p-5 space-y-2">

    <div class="flex justify-between">
      <span>Subtotal</span>
      <span>₹{{ $total }}</span>
    </div>

    <div class="flex justify-between">
      <span>Delivery Charge</span>
      <span>₹0</span>
    </div>

    <div class="flex justify-between font-bold text-lg border-t pt-2">
      <span>Total Payable</span>
      <span class="text-blue-600">₹{{ $total }}</span>
    </div>

  </div>

  <!-- SHIPPING -->
  <div class="bg-white rounded-xl shadow p-5">

    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Shipping Details</h2>

    @if($shipping)
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">

        <p><b>Name:</b> {{ $shipping->shipping_name }}</p>
        <p><b>Phone:</b> {{ $shipping->shipping_phone }}</p>
        <p><b>Email:</b> {{ $shipping->shipping_email }}</p>
        <p><b>City:</b> {{ $shipping->shipping_city }}</p>
        <p class="md:col-span-2"><b>Address:</b> {{ $shipping->shipping_address }}</p>
        <p><b>Pincode:</b> {{ $shipping->shipping_pincode }}</p>

      </div>
    @else
      <p class="text-red-500">Shipping details not available</p>
    @endif

  </div>

</main>

@include('user.footer')

</body>
</html>