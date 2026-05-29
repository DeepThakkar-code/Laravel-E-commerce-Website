<footer class="bg-gray-900 text-gray-300 pt-12 pb-6 fade-up">
  <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10">

    <!-- Brand -->
    <div>
      <h2 class="text-2xl font-bold text-white mb-4">MyStore</h2>
      <p class="text-sm mb-4">
        Your one-stop shop for premium products at unbeatable prices.
      </p>
      <div class="flex space-x-4 text-lg">
        <a href="#" class="hover:text-blue-500"><i class="fab fa-facebook"></i></a>
        <a href="#" class="hover:text-pink-500"><i class="fab fa-instagram"></i></a>
        <a href="#" class="hover:text-blue-400"><i class="fab fa-twitter"></i></a>
        <a href="#" class="hover:text-blue-300"><i class="fab fa-linkedin"></i></a>
      </div>
    </div>

    <!-- Company -->
    <div>
      <h3 class="text-white font-semibold mb-4">Company</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="{{ url('/about') }}" class="hover:text-white">About Us</a></li>
        <li><a href="{{ url('/careers') }}" class="hover:text-white">Careers</a></li>
        <li><a href="{{ url('/blog') }}" class="hover:text-white">Blog</a></li>
        <li><a href="{{ url('/press') }}" class="hover:text-white">Press</a></li>
      </ul>
    </div>

    <!-- Help -->
    <div>
      <h3 class="text-white font-semibold mb-4">Help</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="{{ url('/support') }}" class="hover:text-white">Customer Support</a></li>
        <li><a href="{{ url('/faqs') }}" class="hover:text-white">FAQs</a></li>
        <li><a href="{{ url('/shipping') }}" class="hover:text-white">Shipping</a></li>
        <li><a href="{{ url('/returns') }}" class="hover:text-white">Returns</a></li>
      </ul>
    </div>

    <!-- Newsletter -->
    <div>
      <h3 class="text-white font-semibold mb-4">Stay Updated</h3>
      <p class="text-sm mb-4">Subscribe for latest offers & updates</p>

      <form class="flex">
        <input type="email" placeholder="Enter your email"
          class="w-full px-3 py-2 rounded-l bg-gray-800 text-white focus:outline-none">
        <button type="submit" class="bg-blue-600 px-4 rounded-r hover:bg-blue-700 transition">
          Subscribe
        </button>
      </form>
    </div>

  </div>

  <!-- Bottom -->
  <div class="border-t border-gray-700 mt-10 pt-6 text-center text-sm flex flex-col md:flex-row justify-between items-center">
    <p>© 2026 MyStore. All rights reserved.</p>
    <div class="flex space-x-4 mt-2 md:mt-0">
      <a href="{{ url('/terms') }}" class="hover:text-white text-xs">Terms of Service</a>
      <a href="{{ url('/privacy') }}" class="hover:text-white text-xs">Privacy Policy</a>
    </div>
  </div>
</footer>