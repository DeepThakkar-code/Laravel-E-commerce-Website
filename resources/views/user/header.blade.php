<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 flex justify-between items-center h-16">

        <!-- Logo -->
        <h1 class="text-xl font-bold text-blue-600">MyStore</h1>

        <!-- Mobile Toggle -->
        <input type="checkbox" id="menu-toggle" class="hidden peer">
        <label for="menu-toggle" class="md:hidden text-2xl cursor-pointer">
            <i class="fa fa-bars"></i>
        </label>

        <!-- Menu -->
        <div class="absolute md:static top-16 left-0 w-full md:w-auto bg-white md:bg-transparent 
                    md:flex items-start md:items-center space-y-4 md:space-y-0 md:space-x-6 
                    p-4 md:p-0 shadow md:shadow-none
                    hidden peer-checked:flex flex-col md:flex-row text-gray-700">

            <!-- Home -->
            <a href="{{ url('/') }}" class="hover:text-blue-500">Home</a>

            <!-- Links -->
            <a href="{{ url('/products') }}" class="hover:text-blue-500">Products</a>
            <a href="{{ url('/about') }}" class="hover:text-blue-500">About</a>
            <a href="{{ url('/contact') }}" class="hover:text-blue-500">Contact</a>

            <!-- Wishlist -->
            <a href="{{ url('wishlist') }}" class="relative">
                <i class="fa-solid fa-heart text-xl hover:text-red-500"></i>
                <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs px-1.5 rounded-full">2</span>
            </a>

            <!-- Cart -->
            <a href="{{ url('cart') }}" class="relative">
                <i class="fa-solid fa-cart-shopping text-xl hover:text-green-500"></i>
                <span class="absolute -top-2 -right-3 bg-green-500 text-white text-xs px-1.5 rounded-full">3</span>
            </a>

            <!-- PROFILE -->
            <div class="relative w-full md:w-auto group">

                <input type="checkbox" id="profile-toggle" class="hidden peer md:hidden">

                <label for="profile-toggle"
                    class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-200 hover:bg-blue-100 cursor-pointer">
                    <i class="fa-solid fa-user text-gray-700"></i>
                </label>

                <div class="absolute right-0 top-full pt-2 w-full md:w-60 z-50
                            hidden peer-checked:block group-hover:block">

                    <div class="bg-white rounded-xl shadow-xl border">

                        <div class="px-4 py-3 border-b">
                            <p class="text-sm font-semibold">Hello, User</p>
                            <p class="text-xs text-gray-500">Welcome back</p>
                        </div>

                        <a href="{{ url('myprofile') }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                            <i class="fa-solid fa-user mr-3"></i> My Profile
                        </a>

                        <a href="{{ url('myorders') }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                            <i class="fa-solid fa-box mr-3"></i> My Orders
                        </a>

                        <a href="{{ url('wishlist') }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                            <i class="fa-solid fa-heart mr-3"></i> Wishlist
                        </a>

                        <!-- 🔥 ADD FEEDBACK -->
                        <a href="{{ url('add-feedback') }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                            <i class="fa-solid fa-star mr-3 text-yellow-400"></i> Feedback
                        </a>

                        <!-- 🔥 FAQ -->
                        <a href="{{ url('faqs') }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                            <i class="fa-solid fa-circle-question mr-3"></i> FAQ
                        </a>



                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-lg font-semibold transition mb-3">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</nav>