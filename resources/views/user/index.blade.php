<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>MyStore - Premium E-commerce</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">

  <!-- Navbar -->
  @include('user.header')

  <!-- Hero Slider -->
  <section class="relative h-[300px] sm:h-[400px] md:h-[500px] w-full overflow-hidden">
    <div class="relative h-full w-full">

      <!-- Slide 1 -->
      <input type="radio" name="slider" id="slide1" class="hidden peer" checked>
      <div class="absolute inset-0 transition-opacity duration-700 opacity-100 peer-checked:opacity-100 bg-blue-600 flex items-center justify-center text-center text-white px-4">
        <div>
          <h1 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-4">Shop Smarter, Live Better</h1>
          <p class="text-sm sm:text-base md:text-lg mb-6">Premium quality products at unbeatable prices</p>
          <button class="bg-white text-blue-600 font-semibold px-4 py-2 sm:px-6 sm:py-3 rounded-lg hover:scale-105 transition">
            Start Shopping
          </button>
        </div>
      </div>

      <!-- Slide 2 -->
      <input type="radio" name="slider" id="slide2" class="hidden peer">
      <div class="absolute inset-0 transition-opacity duration-700 opacity-0 peer-checked:opacity-100 bg-green-600 flex items-center justify-center text-center text-white px-4">
        <div>
          <h1 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-4">Latest Gadgets</h1>
          <p class="text-sm sm:text-base md:text-lg mb-6">Grab your favorite tech at best prices</p>
          <button class="bg-white text-green-600 font-semibold px-4 py-2 sm:px-6 sm:py-3 rounded-lg hover:scale-105 transition">
            Shop Now
          </button>
        </div>
      </div>

      <!-- Slide 3 -->
      <input type="radio" name="slider" id="slide3" class="hidden peer">
      <div class="absolute inset-0 transition-opacity duration-700 opacity-0 peer-checked:opacity-100 bg-purple-600 flex items-center justify-center text-center text-white px-4">
        <div>
          <h1 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-4">Exclusive Offers</h1>
          <p class="text-sm sm:text-base md:text-lg mb-6">Limited-time deals just for you</p>
          <button class="bg-white text-purple-600 font-semibold px-4 py-2 sm:px-6 sm:py-3 rounded-lg hover:scale-105 transition">
            Explore
          </button>
        </div>
      </div>
    </div>

    <!-- Navigation -->
    <div class="absolute bottom-4 sm:bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-3 z-20">
      <label for="slide1" class="w-3 h-3 rounded-full bg-white/50 hover:bg-white cursor-pointer"></label>
      <label for="slide2" class="w-3 h-3 rounded-full bg-white/50 hover:bg-white cursor-pointer"></label>
      <label for="slide3" class="w-3 h-3 rounded-full bg-white/50 hover:bg-white cursor-pointer"></label>
    </div>
  </section>

  <!-- Main -->
  <main class="max-w-7xl mx-auto px-3 sm:px-4 py-6 sm:py-10">
    <div class="grid grid-cols-12 gap-4 sm:gap-6">

      <!-- Sidebar -->
      @include('user.sidebar')

      <!-- Products -->
      <section class="col-span-12 md:col-span-9">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
          <h2 class="text-xl sm:text-2xl font-bold">Top Deals</h2>
          <input class="border rounded-full px-4 py-2 w-full sm:w-1/2" placeholder="Search products...">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

          <!-- Product -->
          <div class="bg-white rounded-xl shadow hover:shadow-xl hover:-translate-y-2 transition relative">
            <span class="absolute top-3 left-3 bg-red-500 text-white text-xs px-2 py-1 rounded">-20%</span>

            <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9"
              class="h-48 sm:h-56 md:h-60 w-full object-cover rounded-t-xl">

            <div class="p-4">
              <h3 class="font-bold text-sm sm:text-base">iPhone 14</h3>

              <p class="text-sm sm:text-base">
                <span class="text-green-600 font-bold">$999</span> <del>$1200</del>
              </p>

              <div class="flex justify-between mt-3 text-sm">
                <a href="{{ url('add/product')}}" class="bg-blue-600 text-white px-3 py-1 rounded">Add</a>
                <a href="{{ url('show/product')}}" class="border px-3 py-1 rounded hover:bg-gray-100">View</a>
              </div>
            </div>
          </div>

          <!-- Product 2 -->
          <div class="bg-white rounded-xl shadow hover:shadow-xl hover:-translate-y-2 transition relative">
            <span class="absolute top-3 left-3 bg-red-500 text-white text-xs px-2 py-1 rounded">-20%</span>

            <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9"
              class="h-48 sm:h-56 md:h-60 w-full object-cover rounded-t-xl">

            <div class="p-4">
              <h3 class="font-bold text-sm sm:text-base">iPhone 14</h3>

              <p class="text-sm sm:text-base">
                <span class="text-green-600 font-bold">$999</span> <del>$1200</del>
              </p>

              <div class="flex justify-between mt-3 text-sm">
                <a href="{{ url('add/product')}}" class="bg-blue-600 text-white px-3 py-1 rounded">Add</a>
                <a href="{{ url('show/product')}}" class="border px-3 py-1 rounded hover:bg-gray-100">View</a>
              </div>
            </div>
          </div>

        </div>
      </section>

    </div>
  </main>

  <!-- Footer -->
  @include('user.footer')

</body>
</html>