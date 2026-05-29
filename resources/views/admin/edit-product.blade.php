<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Admin Panel</title>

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
                <h1 class="text-3xl font-bold text-gray-800">Edit Product</h1>
                <p class="text-gray-500">Update product details</p>
            </div>

            <!-- Form Card -->
            <div class="bg-white p-8 rounded-2xl shadow-lg max-w-2xl">

                <form action="{{ route('products.update', $productarray->product_id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <!-- Product Name -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Product Name</label>
                        <input type="text" name="name"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter product name" value="{{ $productarray->product_name }}">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Category</label>

                        <select name="category_id"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

                            <option value="">Select Category</option>

                            @foreach ($categories as $cat)
                                <option value="{{ $cat->category_id }}" {{ $cat->category_id == $productarray->category_id ? 'selected' : '' }}>

                                    {{ $cat->category_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Product Price</label>
                        <input type="number" name="price"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter product price" value="{{ $productarray->product_price }}">
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Product Description</label>
                        <textarea name="description" rows="4"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter product description">{{ $productarray->product_description }}</textarea>
                    </div>

                    <!-- IMAGE SECTION -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Product Image</label>

                        <!-- Old Image -->
                        <div class="mb-3">
                            <p class="text-sm text-gray-500 mb-1">Current Image:</p>
                            <img src="{{ asset('uploads/products/' . $productarray->product_image) }}"
                                class="w-24 h-24 object-cover rounded-lg border shadow">
                        </div>

                        <!-- New Image Upload -->
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Change Image:</p>
                            <input type="file" name="image"
                                class="w-full border border-gray-300 rounded-lg p-2 bg-gray-50">
                            <p class="text-xs text-gray-400 mt-1">
                                Leave blank if you don’t want to change the image
                            </p>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 items-center">
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                            <i class="fas fa-save"></i> Update Product
                        </button>

                        <a href="{{ route('products.index') }}" class="text-gray-600 hover:underline">
                            ← Back
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>

</body>

</html>