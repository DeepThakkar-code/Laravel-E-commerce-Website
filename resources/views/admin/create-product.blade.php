<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Admin Panel</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        @include('admin.sidebar')

        <!-- Main Content -->
        <div class="flex-1 p-8">

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Add New Product</h1>
                <p class="text-gray-500">Fill the details to add a new product</p>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 mb-6 rounded-lg max-w-2xl">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Card -->
            <div class="bg-white p-8 rounded-2xl shadow-lg max-w-2xl">

                <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <!-- Product Name -->
                    <div class="mb-5">
                        <label class="block text-gray-700 font-semibold mb-2">Product Name</label>
                        <input type="text" name="name"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter product name">
                    </div>

                    <!-- Category -->
                    <div class="mb-5">
                        <label class="block text-gray-700 font-semibold mb-2">Category</label>

                        <select name="category_id"
                            class="w-full border border-gray-300 rounded-lg p-3 bg-white focus:ring-2 focus:ring-blue-500">

                            <option value="">Select Category</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->category_id}}">
                                    {{ $category->category_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Price -->
                    <div class="mb-5">
                        <label class="block text-gray-700 font-semibold mb-2">Product Price</label>
                        <input type="number" name="price"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter product price">
                    </div>

                    <!-- Description -->
                    <div class="mb-5">
                        <label class="block text-gray-700 font-semibold mb-2">Product Description</label>
                        <textarea name="description" rows="4"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter product description"></textarea>
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Product Image</label>
                        <input type="file" name="image" class="w-full border border-gray-300 rounded-lg p-2 bg-gray-50">
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 mt-4">
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-plus"></i> Add Product
                        </button>

                        <button type="reset"
                            class="bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500 transition">
                            Reset
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</body>

</html>