    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>FAQ Management - MyStore</title>
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    </head>

    <body class="bg-gray-100">

    <div class="flex min-h-screen">

        {{-- ✅ Sidebar --}}
        <aside class="w-64 bg-white shadow-lg hidden md:block">
            @include('admin.sidebar')
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 p-6">

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">FAQ Management</h1>
                <p class="text-sm text-gray-500">Manage frequently asked questions</p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Add FAQ Card -->
            <div class="bg-white p-6 rounded-xl shadow-md mb-8 max-w-3xl">

                <h2 class="text-lg font-semibold mb-5 text-gray-700">
                    ➕ Add New FAQ
                </h2>

                <form action="{{ route('faqs.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Question -->
                    <div>
                        <label class="text-sm font-medium text-gray-600">Question</label>
                        <input type="text" name="question" placeholder="Enter Question"
                            class="w-full mt-1 border p-3 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" required>
                    </div>

                    <!-- Answer --> 
                    <div>
                        <label class="text-sm font-medium text-gray-600">Answer</label>
                        <textarea name="answer" placeholder="Enter Answer"
                            class="w-full mt-1 border p-3 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none"
                            rows="4" required></textarea>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="text-sm font-medium text-gray-600">Status</label>
                        <select name="status"
                            class="w-full mt-1 border p-3 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <!-- Button -->
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                        Save FAQ
                    </button>

                </form>
            </div>

        </main>

    </div>

    </body>
    </html>