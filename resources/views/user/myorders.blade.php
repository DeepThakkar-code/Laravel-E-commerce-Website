<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Orders - MyStore</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 font-sans text-gray-800">

@include('user.header')

<!-- HEADER -->
<section class="bg-white border-b py-6">
  <div class="max-w-7xl mx-auto px-4">
    <h1 class="text-2xl font-bold">My Orders</h1>
    <p class="text-sm text-gray-500">Track your orders</p>
  </div>
</section>

<!-- MAIN -->
<main class="max-w-7xl mx-auto px-4 py-10 space-y-6">

@foreach ($userOrders as $order)

  <div class="bg-white rounded-2xl shadow-sm p-6 space-y-4">

    <!-- ORDER INFO -->
    <div class="flex justify-between items-center">
      <div class="text-sm text-gray-600">
        <p><span class="font-semibold">Order ID:</span> {{ $order->order_id }}</p>
        <p><span class="font-semibold">Date:</span> {{ $order->order_date }}</p>
      </div>

      <div>
        <span class="px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-700">
          {{ $order->order_status }}
        </span>
      </div>
    </div>

    <!-- VIEW BUTTON -->
    <div class="pt-3">
      <a href="{{ url('/order-details/'.$order->order_id) }}"
         class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
        View Details
      </a>
    </div>

  </div>

@endforeach

</main>

@include('user.footer')

</body>
</html>