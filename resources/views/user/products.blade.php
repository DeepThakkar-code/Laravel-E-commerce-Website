<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products - MyStore</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">

  @include('user.sidebar')

  <!-- HERO -->
  <section class="relative h-[300px] flex items-center justify-center text-white text-center">
    <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=1600"
      class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/60"></div>

    <div class="relative z-10">
      <h1 class="text-4xl font-bold">Shop Premium Collection</h1>
      <p class="text-sm mt-2 opacity-90">Best products for you</p>
    </div>
  </section>

  <main class="max-w-7xl mx-auto px-4 py-10">

    <div class="grid grid-cols-12 gap-6">

      <!-- SIDEBAR -->
      <div class="col-span-12 md:col-span-3">
        @include('user.sidebar')
      </div>

      <!-- PRODUCTS -->
      <div class="col-span-12 md:col-span-9">

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
          <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 border border-green-300">
            {{ session('success') }}
          </div>
        @endif

        <!-- TOP BAR -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">

          <!-- Search -->
          <div class="relative w-full md:w-1/2">
            <input
              class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-300 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
              placeholder="Search products...">
            <i class="fa fa-search absolute left-3 top-3 text-gray-400"></i>
          </div>

          <!-- Sort -->
          <select class="border px-4 py-2 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <option>Sort by Latest</option>
            <option>Price Low to High</option>
            <option>Price High to Low</option>
          </select>
        </div>

        <!-- PRODUCT GRID -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

          @foreach ($fetchp as $product)

            <!-- CARD -->
            <div
              class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 hover:-translate-y-2 overflow-hidden">

              <!-- IMAGE -->
              <div class="relative group">
                <span class="absolute top-3 left-3 bg-red-500 text-white text-xs px-2 py-1 rounded z-10">
                  -20%
                </span>

                <img src="{{ asset('uploads/products/' . $product->product_image) }}"
                  class="h-52 w-full object-cover transition duration-300 group-hover:scale-110">

                <!-- HOVER OVERLAY -->
                <div
                  class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                  <a href="{{ url('show/product', $product->product_id)}}"
                    class="bg-white px-4 py-2 text-sm rounded-lg shadow hover:bg-gray-100">
                    Quick View
                  </a>
                </div>
              </div>

              <!-- CONTENT -->
              <div class="p-4 space-y-2">

                <!-- NAME -->
                <h3 class="font-semibold text-gray-800 text-sm line-clamp-2">
                  {{ $product->product_name }}
                </h3>

                <!-- RATING -->
                <div class="flex items-center gap-1 text-yellow-400 text-xs">
                  <i class="fa fa-star"></i>
                  <i class="fa fa-star"></i>
                  <i class="fa fa-star"></i>
                  <i class="fa fa-star"></i>
                  <span class="text-gray-500 ml-1">(4.0)</span>
                </div>

                <!-- PRICE -->
                <div class="flex items-center gap-2">
                  <span class="text-green-600 font-bold text-lg">
                    ₹{{ number_format($product->product_price) }}
                  </span>
                  <del class="text-gray-400 text-sm">₹1200</del>
                </div>

                <!-- BUTTONS -->
                <div class="flex gap-2 pt-2">

                  <!-- ADD TO CART -->
                  <form action="{{ url('add-to-cart-process', $product->product_id) }}" method="POST" class="flex-1">
                    @csrf
                    <!-- IMPORTANT FIX -->
                    <input type="hidden" name="product_id" value="{{ $product->product_id }}">


                    <button type="submit"
                      class="w-full bg-yellow-400 hover:bg-yellow-500 text-xs py-2 rounded-lg font-semibold shadow flex items-center justify-center gap-1 transition">
                      <i class="fa fa-cart-plus"></i> Add
                    </button>
                  </form>

                  <!-- VIEW -->
                  <a href="{{ url('show/product', $product->product_id)}}"
                    class="flex-1 border text-center py-2 rounded-lg hover:bg-gray-100 text-xs transition">
                    View
                  </a>

                </div>

              </div>
            </div>

          @endforeach

        </div>

      </div>
    </div>

  </main>

  @include('user.footer')

</body>

</html>