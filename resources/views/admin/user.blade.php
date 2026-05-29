<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - MyStore</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">

    <!-- USER SIDEBAR -->
    @include('admin.sidebar')

    <!-- MAIN -->
    <div class="flex-1 flex flex-col overflow-y-auto">

        <!-- USER TOPBAR -->
        @include('admin.topbar')

        <!-- CONTENT -->
        <main class="p-6 space-y-6">

            <!-- PAGE TITLE -->
            <div>
                <h1 class="text-2xl font-bold text-gray-700">My Dashboard</h1>
                <p class="text-gray-500 text-sm">Welcome back 👋</p>
            </div>

            <!-- USER STATS -->
            <div class="grid md:grid-cols-4 gap-6">

                <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">My Orders</p>
                        <h2 class="text-2xl font-bold">12</h2>
                    </div>
                    <i class="fa-solid fa-cart-shopping text-blue-500 text-2xl"></i>
                </div>

                <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Wishlist</p>
                        <h2 class="text-2xl font-bold">5</h2>
                    </div>
                    <i class="fa-solid fa-heart text-red-500 text-2xl"></i>
                </div>

                <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Cart Items</p>
                        <h2 class="text-2xl font-bold">3</h2>
                    </div>
                    <i class="fa-solid fa-bag-shopping text-green-500 text-2xl"></i>
                </div>

                <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Spent</p>
                        <h2 class="text-2xl font-bold">$1,250</h2>
                    </div>
                    <i class="fa-solid fa-dollar-sign text-purple-500 text-2xl"></i>
                </div>

            </div>

            <!-- RECENT ORDERS -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold mb-4">My Recent Orders</h2>

                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="py-2">Order ID</th>
                            <th>Product</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3">#2001</td>
                            <td>iPhone 14</td>
                            <td>$900</td>
                            <td>
                                <span class="bg-green-100 text-green-600 px-2 py-1 text-xs rounded">
                                    Delivered
                                </span>
                            </td>
                        </tr>

                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3">#2002</td>
                            <td>Shoes</td>
                            <td>$120</td>
                            <td>
                                <span class="bg-yellow-100 text-yellow-600 px-2 py-1 text-xs rounded">
                                    Pending
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="grid md:grid-cols-3 gap-6">

                <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                    <i class="fa-solid fa-store text-blue-600 text-xl mb-2"></i>
                    <h3 class="font-semibold">Shop Now</h3>
                    <p class="text-sm text-gray-500">Browse latest products</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                    <i class="fa-solid fa-heart text-red-500 text-xl mb-2"></i>
                    <h3 class="font-semibold">View Wishlist</h3>
                    <p class="text-sm text-gray-500">Your saved items</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                    <i class="fa-solid fa-user text-green-600 text-xl mb-2"></i>
                    <h3 class="font-semibold">My Profile</h3>
                    <p class="text-sm text-gray-500">Update account details</p>
                </div>

            </div>

        </main>
    </div>
</div>

</body>
</html>