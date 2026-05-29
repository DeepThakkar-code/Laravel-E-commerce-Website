<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - MyStore</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">

  <!-- Navbar -->
  @include('user.header')

  <!-- Hero Slider -->
  <section class="relative h-[250px] sm:h-[320px] md:h-[400px] w-full overflow-hidden">
    <div class="relative h-full w-full">

      <!-- Slide 1 -->
      <input type="radio" name="aboutSlider" id="slide1" class="hidden peer" checked>
      <div class="absolute inset-0 transition-opacity duration-700 opacity-100 peer-checked:opacity-100 flex items-center justify-center text-center text-white px-4">
        <img src="https://images.unsplash.com/photo-1521334884684-d80222895322?auto=format&fit=crop&w=1600&q=90"
          class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 bg-black/50 p-4 sm:p-6 rounded-md">
          <h1 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-4">Our Journey</h1>
          <p class="text-sm sm:text-base md:text-xl">From humble beginnings to a premium shopping experience</p>
        </div>
      </div>

      <!-- Slide 2 -->
      <input type="radio" name="aboutSlider" id="slide2" class="hidden peer">
      <div class="absolute inset-0 transition-opacity duration-700 opacity-0 peer-checked:opacity-100 flex items-center justify-center text-center text-white px-4">
        <img src="https://images.unsplash.com/photo-1521334884684-d80222895322?auto=format&fit=crop&w=1600&q=90"
          class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 bg-black/50 p-4 sm:p-6 rounded-md">
          <h1 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-4">Our Journey</h1>
          <p class="text-sm sm:text-base md:text-xl">From humble beginnings to a premium shopping experience</p>
        </div>
      </div>

      <!-- Slide 3 -->
      <input type="radio" name="aboutSlider" id="slide3" class="hidden peer">
      <div class="absolute inset-0 transition-opacity duration-700 opacity-0 peer-checked:opacity-100 flex items-center justify-center text-center text-white px-4">
        <img src="https://images.unsplash.com/photo-1521334884684-d80222895322?auto=format&fit=crop&w=1600&q=90"
          class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 bg-black/50 p-4 sm:p-6 rounded-md">
          <h1 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-4">Our Journey</h1>
          <p class="text-sm sm:text-base md:text-xl">From humble beginnings to a premium shopping experience</p>
        </div>
      </div>

    </div>

    <!-- Navigation Dots -->
    <div class="absolute bottom-4 sm:bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-3 z-20">
      <label for="slide1" class="w-3 h-3 rounded-full bg-white/60 hover:bg-white cursor-pointer"></label>
      <label for="slide2" class="w-3 h-3 rounded-full bg-white/60 hover:bg-white cursor-pointer"></label>
      <label for="slide3" class="w-3 h-3 rounded-full bg-white/60 hover:bg-white cursor-pointer"></label>
    </div>
  </section>

  <!-- About Content -->
  <main class="max-w-7xl mx-auto px-3 sm:px-4 py-10 sm:py-16 space-y-12 sm:space-y-16">

    <!-- Company Story -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-10 items-center">
      <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1000&q=90"
        class="w-full rounded-xl shadow-lg object-cover h-60 sm:h-72 md:h-80">
      <div>
        <h2 class="text-2xl sm:text-3xl font-bold mb-4">Who We Are</h2>
        <p class="text-gray-700 mb-4 text-sm sm:text-base">
          At MyStore, we focus on delivering a seamless online shopping experience with premium quality products.
        </p>
        <p class="text-gray-700 text-sm sm:text-base">
          Our platform is built with trust, innovation, and customer satisfaction at its core.
        </p>
      </div>
    </section>

    <!-- Mission / Vision / Values -->
    <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8 text-center">
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition">
        <i class="fa fa-bullseye text-blue-600 text-2xl sm:text-3xl mb-4"></i>
        <h3 class="text-lg sm:text-xl font-bold mb-2">Mission</h3>
        <p class="text-gray-600 text-sm sm:text-base">Deliver quality products at affordable prices.</p>
      </div>

      <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition">
        <i class="fa fa-lightbulb text-green-600 text-2xl sm:text-3xl mb-4"></i>
        <h3 class="text-lg sm:text-xl font-bold mb-2">Vision</h3>
        <p class="text-gray-600 text-sm sm:text-base">To redefine digital shopping experiences.</p>
      </div>

      <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition">
        <i class="fa fa-handshake text-purple-600 text-2xl sm:text-3xl mb-4"></i>
        <h3 class="text-lg sm:text-xl font-bold mb-2">Values</h3>
        <p class="text-gray-600 text-sm sm:text-base">Integrity, innovation, and customer-first approach.</p>
      </div>
    </section>

    <!-- Team -->
    <section>
      <h2 class="text-2xl sm:text-3xl font-bold mb-8 text-center">Meet Our Team</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">

        <div class="bg-white rounded-xl shadow p-6 text-center hover:shadow-xl transition">
          <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=400&q=90"
            class="w-20 h-20 sm:w-24 sm:h-24 mx-auto rounded-full mb-4">
          <h3 class="font-bold text-base sm:text-lg">John Doe</h3>
          <p class="text-gray-600 text-sm">Founder & CEO</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 text-center hover:shadow-xl transition">
          <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=90"
            class="w-20 h-20 sm:w-24 sm:h-24 mx-auto rounded-full mb-4">
          <h3 class="font-bold text-base sm:text-lg">Jane Smith</h3>
          <p class="text-gray-600 text-sm">Head of Marketing</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 text-center hover:shadow-xl transition">
          <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=400&q=90"
            class="w-20 h-20 sm:w-24 sm:h-24 mx-auto rounded-full mb-4">
          <h3 class="font-bold text-base sm:text-lg">Mike Johnson</h3>
          <p class="text-gray-600 text-sm">Lead Developer</p>
        </div>

      </div>
    </section>

    <!-- CTA -->
    <section class="bg-blue-600 text-white text-center p-6 sm:p-12 rounded-xl shadow-lg">
      <h2 class="text-2xl sm:text-3xl font-bold mb-4">Explore Our Products</h2>
      <p class="mb-6 text-sm sm:text-base">Discover premium quality items at great prices.</p>
      <a href="{{ url('/home') }}"
        class="bg-white text-blue-600 font-semibold px-4 py-2 sm:px-6 sm:py-3 rounded-lg hover:scale-105 transition">
        Shop Now
      </a>
    </section>

  </main>

  <!-- Footer -->
  @include('user.footer')

</body>
</html>