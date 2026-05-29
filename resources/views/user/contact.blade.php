<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - MyStore</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 font-sans">

@include('user.header')

<!-- HERO -->
<section class="relative h-[400px] flex items-center justify-center text-white overflow-hidden">
  <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?q=80&w=1600"
    class="absolute inset-0 w-full h-full object-cover">

  <div class="absolute inset-0 bg-black/60"></div>

  <div class="relative z-10 text-center px-4 max-w-2xl">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Get in Touch</h1>
    <p class="text-gray-200 mb-6">We’re here to help you anytime.</p>

    <div class="flex justify-center gap-4 flex-wrap">
      <a href="#contactForm"
        class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg shadow transition">
        Send Message
      </a>

      <a href="#map"
        class="border border-white px-6 py-3 rounded-lg hover:bg-white hover:text-black transition">
        View Location
      </a>
    </div>
  </div>
</section>

<!-- MAIN -->
<main class="max-w-7xl mx-auto px-4 py-12 grid lg:grid-cols-5 gap-8">

  <!-- LEFT -->
  <div class="lg:col-span-2 space-y-6">
    <h2 class="text-3xl font-bold">Contact Info</h2>
    <p class="text-gray-600">Reach out anytime.</p>

    <div class="space-y-4">

      <div class="flex items-center gap-4 bg-white p-4 rounded-xl shadow hover:shadow-md transition">
        <i class="fa fa-map-marker-alt text-blue-600 text-xl"></i>
        <div>
          <h4 class="font-semibold">Address</h4>
          <p class="text-gray-500 text-sm">Ahmedabad, Gujarat</p>
        </div>
      </div>

      <div class="flex items-center gap-4 bg-white p-4 rounded-xl shadow hover:shadow-md transition">
        <i class="fa fa-phone text-blue-600 text-xl"></i>
        <div>
          <h4 class="font-semibold">Phone</h4>
          <p class="text-gray-500 text-sm">+91 98765 43210</p>
        </div>
      </div>

      <div class="flex items-center gap-4 bg-white p-4 rounded-xl shadow hover:shadow-md transition">
        <i class="fa fa-envelope text-blue-600 text-xl"></i>
        <div>
          <h4 class="font-semibold">Email</h4>
          <p class="text-gray-500 text-sm">support@mystore.com</p>
        </div>
      </div>

    </div>

    <!-- Social -->
    <div class="flex gap-3 pt-4">
      <a href="#" class="p-3 bg-white rounded-full shadow hover:bg-blue-600 hover:text-white transition">
        <i class="fab fa-facebook-f"></i>
      </a>
      <a href="#" class="p-3 bg-white rounded-full shadow hover:bg-blue-600 hover:text-white transition">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="#" class="p-3 bg-white rounded-full shadow hover:bg-blue-600 hover:text-white transition">
        <i class="fab fa-twitter"></i>
      </a>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="lg:col-span-3 space-y-4">

    <!-- SESSION MESSAGE -->
    @if(session('success'))
    <div class="flex items-center justify-between bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow">
      <p class="text-sm font-medium truncate">
        {{ session('success') }}
      </p>
      <span class="ml-3 cursor-pointer">&times;</span>
    </div>
    @endif

    <!-- FORM -->
    <div id="contactForm" class="bg-white p-8 rounded-2xl shadow-lg">
      <h2 class="text-2xl font-bold mb-6">Send Message</h2>

      <form action="{{ url('contactprocess') }}" method="post" class="space-y-5">
        @csrf

        <div class="grid md:grid-cols-2 gap-4">
          <input type="text" name="name" placeholder="Full Name"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">

          <input type="email" name="email" placeholder="Email"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <textarea name="message" rows="5" placeholder="Your Message"
          class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"></textarea>

        <button type="submit"
          class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 active:scale-95 transition">
          Send Message
        </button>
      </form>
    </div>

  </div>
</main>

<!-- MAP -->
<section id="map" class="max-w-7xl mx-auto px-4 pb-12">
  <div class="rounded-2xl overflow-hidden shadow-lg">
    <iframe class="w-full h-[350px]"
      src="https://maps.google.com/maps?q=Ahmedabad&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
  </div>
</section>

@include('user.footer')

</body>
</html>