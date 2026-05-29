<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminPanel - MyStore</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR -->
        @include('admin.sidebar')

        <!-- MAIN -->
        <div class="flex-1 flex flex-col overflow-y-auto">

            <!-- TOPBAR -->
            @include('admin.topbar')

            <!-- CONTENT -->
            <main class="p-6 space-y-6">

                <!-- PAGE TITLE -->
                <div>
                    <h1 class="text-2xl font-bold text-gray-700">Dashboard</h1>
                    <p class="text-gray-500 text-sm">Welcome back, Admin 👋</p>
                </div>

                <!-- STATS CARDS -->
                <div class="grid md:grid-cols-4 gap-6">

                    <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Sales</p>
                            <h2 class="text-2xl font-bold">$25,000</h2>
                        </div>
                        <i class="fa-solid fa-dollar-sign text-green-500 text-2xl"></i>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Orders</p>
                            <h2 class="text-2xl font-bold">1,200</h2>
                        </div>
                        <i class="fa-solid fa-cart-shopping text-blue-500 text-2xl"></i>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Customers</p>
                            <h2 class="text-2xl font-bold">850</h2>
                        </div>
                        <i class="fa-solid fa-users text-purple-500 text-2xl"></i>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Products</p>
                            <h2 class="text-2xl font-bold">320</h2>
                        </div>
                        <i class="fa-solid fa-box text-orange-500 text-2xl"></i>
                    </div>

                </div>

                <!-- RECENT ORDERS -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Recent Orders</h2>

                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="py-2">Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($products as $order )
                            
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3">{{ $order->order_id }}</td>
                                <td>{{ $order->user_id }}</td>
                                <td>{{ $order->product_price }}</td>
                                <td>
                                    <span class="bg-green-100 text-green-600 px-2 py-1 text-xs rounded">
                                        Completed
                                    </span>
                                </td>
                            </tr>

                            

                       
                        </tbody>
                            @endforeach

                    </table>
                </div>

                <!-- QUICK ACTIONS -->
                <div class="grid md:grid-cols-3 gap-6">

                    <a href="{{ url('admin/products/create') }}">
                        <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                            <i class="fa-solid fa-plus text-blue-600 text-xl mb-2"></i>
                            <h3 class="font-semibold">Add Product</h3>
                            <p class="text-sm text-gray-500">Create new product listing</p>
                        </div>
                    </a>
                    
                    <a href="{{ url('admin/categories/create') }}">
                    <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                        <i class="fa-solid fa-layer-group text-green-600 text-xl mb-2"></i>
                        <h3 class="font-semibold">Manage Categories</h3>
                        <p class="text-sm text-gray-500">Edit product categories</p>
                    </div>
                    </a>

                    <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                        <i class="fa-solid fa-chart-line text-purple-600 text-xl mb-2"></i>
                        <h3 class="font-semibold">View Reports</h3>
                        <p class="text-sm text-gray-500">Analyze performance</p>
                    </div>

                </div>

            </main>
        </div>
    </div>

</body>

</html>