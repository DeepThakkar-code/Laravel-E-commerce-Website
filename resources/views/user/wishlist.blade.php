<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - MyStore</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans text-gray-800">

    @include('user.header')

    <!-- HEADER -->
    <section class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 py-5 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">My Wishlist ❤️</h1>
                <p class="text-sm text-gray-500">
                    {{ count($wishlistproduct) }} items saved
                </p>
            </div>

            <a href="{{ url('/products') }}" class="text-blue-600 font-medium hover:underline">
                Continue Shopping →
            </a>
        </div>
    </section>

    <!-- MAIN -->
    <main class="max-w-7xl mx-auto px-4 py-10">

        @if($wishlistproduct->count() > 0)

            <!-- GRID -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                @foreach($wishlistproduct as $product)

                    <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition group overflow-hidden border">

                        <!-- IMAGE -->
                        <div class="relative overflow-hidden">

                            <img src="{{ asset('uploads/products/' . $product->product_image) }}"
                                class="h-52 w-full object-cover transition duration-300 group-hover:scale-110">

                            <!-- TOP BADGE -->
                            <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs px-2 py-1 rounded">
                                Wishlist
                            </span>

                            <!-- REMOVE ICON -->
                            <a href="{{ url('wishlist/delete/' . $product->wishlist_id) }}"
                                class="absolute top-3 right-3 bg-white p-2 rounded-full shadow hover:bg-red-100 transition">
                                <i class="fa-solid fa-heart text-red-500"></i>
                            </a>

                            <!-- HOVER ACTION -->
                            <div
                                class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">

                                <form action="{{ url('/add-to-cart-process', $product->product_id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="bg-yellow-400 hover:bg-yellow-500 text-black px-4 py-2 rounded-lg font-semibold shadow">
                                        Add to Cart
                                    </button>
                                </form>

                            </div>

                        </div>

                        <!-- CONTENT -->
                        <div class="p-4 space-y-2">

                            <h3 class="font-semibold text-gray-800 line-clamp-1">
                                {{ $product->product_name }}
                            </h3>

                            <!-- PRICE SECTION -->
                            <div class="flex items-center gap-2 mt-1">

                                <span class="text-lg font-bold text-green-600">
                                    ₹{{ $product->product_price }}
                                </span>

                                <!-- Fake original price (optional) -->
                                <span class="text-sm text-gray-400 line-through">
                                    ₹{{ $product->product_price + 500 }}
                                </span>

                                <span class="text-xs text-green-600 font-medium">
                                    20% off
                                </span>

                            </div>

                            <!-- ACTION BUTTONS -->
                            <div class="flex gap-2 mt-4">

                                <!-- MOVE TO CART -->
                                <form action="{{ url('/add-to-cart-process', $product->product_id) }}" method="POST"
                                    class="flex-1">
                                    @csrf
                                    <button type="submit"
                                        class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 text-sm py-2.5 rounded-lg font-semibold shadow">
                                        Move to Cart
                                    </button>
                                </form>

                                <!-- REMOVE -->
                                <a href="{{ url('wishlist/delete/' . $product->wishlist_id) }}"
                                    onclick="return confirm('Are you sure you want to remove this item from wishlist?')"
                                    class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-2.5 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <!-- EMPTY STATE -->
            <div class="text-center py-20">

                <div class="bg-white inline-block p-10 rounded-xl shadow-sm">
                    <i class="fa-regular fa-heart text-6xl text-gray-300 mb-4"></i>

                    <h2 class="text-xl font-semibold text-gray-600">
                        Your Wishlist is Empty
                    </h2>

                    <p class="text-gray-400 mt-2">
                        Save items you like ❤️ and review them anytime
                    </p>

                    <a href="{{ url('/products') }}"
                        class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow">
                        Browse Products
                    </a>
                </div>

            </div>

        @endif

    </main>

    @include('user.footer')

</body>

</html>