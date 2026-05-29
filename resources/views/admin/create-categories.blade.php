<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content -->
    <div class="flex-1 flex items-center justify-center">

        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">

            <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">
                Add Category
            </h1>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                    <ul class="text-sm">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('categories.store') }}" method="post">
                @csrf

                <div class="mb-4">
                    <label class="block mb-2 text-gray-700 font-semibold">
                        Category Name
                    </label>

                    <input 
                        type="text" 
                        name="name" 
                        placeholder="Category Name"
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <!-- Buttons -->
                <div class="flex justify-between">
                    <input 
                        type="submit" 
                        value="Save"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 cursor-pointer">

                    <input 
                        type="reset" 
                        value="Reset"
                        class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500 cursor-pointer">
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>