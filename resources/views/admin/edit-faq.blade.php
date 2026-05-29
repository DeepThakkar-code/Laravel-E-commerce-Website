<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit FAQ</title>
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
    <main class="flex-1 p-6">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edit FAQ</h1>
            <p class="text-sm text-gray-500">Update FAQ details</p>
        </div>

        <!-- Card -->
        <div class="bg-white p-6 rounded-xl shadow-md max-w-3xl">

            <form action="{{ route('faqs.update', $faq->faq_id) }}" method="POST" class="space-y-4">

                @csrf
                @method('PATCH')

                <!-- Question -->
                <div>
                    <label class="text-sm font-medium text-gray-600">Question</label>
                    <input type="text" name="question"
                        value="{{ $faq->faq_question }}"
                        class="w-full mt-1 border p-3 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none"
                        required>
                </div>

                <!-- Answer -->
                <div>
                    <label class="text-sm font-medium text-gray-600">Answer</label>
                    <textarea name="answer" rows="4"
                        class="w-full mt-1 border p-3 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none"
                        required>{{ $faq->faq_answer }}</textarea>
                </div>

                <!-- Status -->
                <div>
                    <label class="text-sm font-medium text-gray-600">Status</label>

                    <select name="status"
                        class="w-full mt-1 border p-3 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

                        <option value="1" @selected($faq->faq_status == 1)>Active</option>
                        <option value="0" @selected($faq->faq_status == 0)>Inactive</option>

                    </select>
                </div>

                <!-- Button -->
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                    Update FAQ
                </button>

            </form>

        </div>

    </main>

</div>

</body>
</html>