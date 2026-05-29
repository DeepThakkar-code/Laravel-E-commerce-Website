<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>FAQ List - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white shadow-lg hidden md:block">
        @include('admin.sidebar')
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col">

        {{-- Topbar --}}
        @include('admin.topbar')

        {{-- Page Content --}}
        <main class="p-4 sm:p-6 md:p-8">

            <!-- Header + Search -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

                <!-- Title -->
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">FAQ List</h1>
                    <p class="text-sm text-gray-500">Manage all FAQs</p>
                </div>

                <!-- Search + Add -->
                <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">

                    <!-- Search Form -->
                    <form action="{{ url('admin/faqs') }}" method="GET" class="flex w-full sm:w-auto">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search question or answer..."
                            class="border rounded-l-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 outline-none w-full">

                        <button class="bg-gray-200 px-4 rounded-r-lg hover:bg-gray-300">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>

                    <!-- Add Button -->
                    <a href="{{ url('admin/faqs/create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm whitespace-nowrap text-center">
                        + Add FAQ
                    </a>

                </div>

            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Table -->
            <div class="bg-white rounded-xl shadow overflow-x-auto">

                <table class="w-full min-w-[700px]">

                    <thead class="bg-gray-100 text-gray-700 text-left text-sm">
                        <tr>
                            <th class="p-4">#</th>
                            <th class="p-4">Question</th>
                            <th class="p-4">Answer</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="text-sm">

                        @forelse($faqs as $faq)
                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-4">{{ $loop->iteration }}</td>

                                <td class="p-4 font-medium text-gray-800">
                                    {{ $faq->faq_question }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ Str::limit($faq->faq_answer, 50) }}
                                </td>

                                <td class="p-4">
                                    @if($faq->faq_status == 1)
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                            Active
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="p-4 text-center">
                                    <div class="flex justify-center items-center gap-3">

                                        <!-- Edit -->
                                        <a href="{{ route('faqs.edit', $faq->faq_id) }}"
                                            class="text-blue-600 hover:text-blue-800">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('faqs.destroy', $faq->faq_id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this FAQ?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center p-6 text-gray-500">
                                    No FAQs found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </main>

    </div>

</div>

</body>
</html>