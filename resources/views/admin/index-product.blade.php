<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Admin Panel</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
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

                <!-- HEADER -->
                <div class="flex flex-wrap justify-between items-center gap-4">
                    <h1 class="text-2xl font-bold text-gray-800">Products</h1>

                    <a href="{{ url('admin/products/create') }}"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 text-sm flex items-center gap-2 shadow">
                        <i class="fa fa-plus"></i> Add Product
                    </a>
                </div>

                <!-- FILTER + SEARCH -->
                <div class="bg-white p-4 rounded-xl shadow flex flex-wrap gap-4 justify-between items-center">

                    <input type="text" placeholder="Search product..."
                        class="border px-4 py-2 rounded-lg w-full md:w-1/3 focus:ring-2 focus:ring-blue-500 outline-none">

                    <div class="flex gap-4">
                        <select class="border px-4 py-2 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            <option>All Categories</option>
                            <option>Electronics</option>
                            <option>Fashion</option>
                        </select>

                        <select class="border px-4 py-2 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            <option>Status</option>
                            <option>Active</option>
                            <option>Draft</option>
                        </select>
                    </div>

                </div>

                <!-- PRODUCT TABLE -->
                <div class="bg-white rounded-xl shadow overflow-hidden">

                    <table class="w-full text-sm text-left">

                        <!-- HEAD -->
                        <thead class="bg-gray-50 border-b text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="p-4">ID</th>
                                <th class="p-4">Name</th>
                                <th class="p-4">Category Name</th>
                                <th class="p-4">Price</th>
                                <th class="p-4">Description</th>
                                <th class="p-4">Image</th>
                                <th class="p-4 text-center">Actions</th>
                            </tr>
                        </thead>

                        <!-- BODY -->
                        <tbody class="text-gray-700">

                            @foreach ($productarray as $product)

                                <tr class="border-b hover:bg-gray-50 transition">

                                    <td class="p-4 font-medium">
                                        {{ $product->product_id }}
                                    </td>

                                    <td class="p-4">
                                        {{ $product->product_name }}
                                    </td>

                                    <td class="p-4">
                                        @php $found = false; @endphp

                                        @foreach ($categories as $cat)
                                            @if ($cat->category_id == $product->category_id)
                                                {{ $cat->category_name }}
                                                @php $found = true; @endphp
                                                @break
                                            @endif
                                        @endforeach

                                        @if (!$found)
                                            No Category
                                        @endif
                                    </td>   

                                    <td class="p-4 text-blue-600 font-semibold">
                                        ₹{{ $product->product_price }}
                                    </td>

                                    <td class="p-4 max-w-xs truncate">
                                        {{ $product->product_description }}
                                    </td>

                                    <td class="p-4">
                                        <img src="{{ asset('uploads/products/' . $product->product_image) }}"
                                            class="w-12 h-12 object-cover rounded-lg border">
                                    </td>

                                    <td class="p-4">
                                        <div class="flex justify-center gap-2">

                                            <!-- Edit -->
                                            <a href="{{ route('products.edit', $product->product_id) }}"
                                                class="bg-green-500 text-white px-3 py-1 rounded-md text-xs hover:bg-green-600 flex items-center gap-1">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>

                                            <!-- Delete -->
                                            <form action="{{ route('products.destroy', $product->product_id) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 text-white px-3 py-1 rounded-md text-xs hover:bg-red-600 flex items-center gap-1">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="flex flex-wrap justify-between items-center gap-4">

                    <p class="text-sm text-gray-600">
                        Showing 1 to 10 of 50 products
                    </p>

                    <div class="flex gap-2">
                        <button class="px-3 py-1 border rounded hover:bg-gray-100">Prev</button>
                        <button class="px-3 py-1 bg-blue-600 text-white rounded">1</button>
                        <button class="px-3 py-1 border rounded hover:bg-gray-100">2</button>
                        <button class="px-3 py-1 border rounded hover:bg-gray-100">Next</button>
                    </div>

                </div>

            </main>

        </div>

    </div>

</body>

</html>