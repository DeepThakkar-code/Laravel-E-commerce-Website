<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Admin Panel</title>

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

                <!-- HEADER -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <h1 class="text-3xl font-bold text-gray-800">Categories</h1>
                    <a href="{{route(('categories.create')) }}"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 text-sm flex items-center gap-2 shadow-lg transition-transform transform hover:scale-105">
                        <i class="fa fa-plus"></i> Add Category
                    </a>
                </div>

                <!-- SEARCH -->
                <div class="bg-white p-4 rounded-xl shadow-md flex items-center">
                    <i class="fa fa-search text-gray-400 mr-3"></i>
                    <input type="text" placeholder="Search category..."
                        class="border border-gray-300 px-4 py-2 rounded-lg w-full md:w-1/3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                </div>

                <!-- CATEGORY TABLE -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <table class="w-full text-left text-sm">
                        <!-- HEAD -->
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="p-4 font-semibold text-gray-600 uppercase tracking-wider">Category ID</th>
                                <th class="p-4 font-semibold text-gray-600 uppercase tracking-wider">Category Name</th>
                                <th class="p-4 text-center font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>

                        <!-- BODY -->
                        <tbody>
                            @foreach($catarray as $cat)
                                <tr class="border-b hover:bg-gray-50 transition-colors">
                                    <td class="p-4 text-gray-700">{{ $cat->category_id }}</td>
                                    <td class="p-4 text-gray-700">{{ $cat->category_name }}</td>
                                    <td class="p-4 text-center flex justify-center gap-2">
                                        <a href="{{ route('categories.edit', $cat->category_id) }}"
                                            class="flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white font-medium text-sm rounded-lg hover:bg-yellow-600 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                                            <i class="fa fa-pen-to-square"></i> Edit
                                        </a>
                                        <form action="{{ route('categories.destroy', $cat->category_id) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white font-medium text-sm rounded-lg hover:bg-red-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- ADD CATEGORY FORM -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-lg font-semibold mb-4 text-gray-800 border-b pb-2">Add New Category</h2>

                    <form class="flex flex-col md:flex-row gap-4">
                        <input placeholder="Category Name"
                            class="flex-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">

                        <select
                            class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                            <option>Select Status</option>
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>

                        <button type="button" class="bg-blue-600 text-white px-6 rounded-lg hover:bg-blue-700 shadow-md transition-transform transform hover:scale-105">
                            Add
                        </button>
                    </form>
                </div>

            </main>

        </div>
    </div>
</body>

</html>