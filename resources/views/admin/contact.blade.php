<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Contact Messages</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">

<!-- ✅ MOBILE TOGGLE -->
<input type="checkbox" id="sidebar-toggle" class="hidden peer">

<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="fixed md:static z-50 top-0 left-0 w-64 h-full bg-gray-900 text-white
        transform -translate-x-full peer-checked:translate-x-0 md:translate-x-0
        transition duration-300">

        @include('admin.sidebar')
    </aside>

    <!-- OVERLAY -->
    <label for="sidebar-toggle"
        class="fixed inset-0 bg-black/40 z-40 hidden peer-checked:block md:hidden"></label>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col overflow-y-auto">

        <!-- TOPBAR -->
        <div class="bg-white shadow px-4 h-14 flex items-center justify-between md:justify-end">

            <!-- MENU -->
            <label for="sidebar-toggle" class="md:hidden text-xl cursor-pointer">
                <i class="fa fa-bars"></i>
            </label>

            @include('admin.topbar')
        </div>

        <!-- CONTENT -->
        <main class="p-4 sm:p-6 space-y-6">

            <!-- HEADER -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">

                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                        Contact Messages
                    </h1>
                    <p class="text-gray-500 text-sm">Manage user inquiries</p>
                </div>

            </div>

            <!-- TABLE CARD -->
            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <div class="p-4 border-b">
                    <h2 class="text-lg font-semibold text-gray-700">
                        All Messages
                    </h2>
                </div>

                <!-- SCROLL WRAPPER -->
                <div class="overflow-x-auto">

                    <table class="min-w-[800px] w-full text-sm text-left">

                        <!-- HEAD -->
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">ID</th>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Message</th>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3 text-center">Action</th>
                            </tr>
                        </thead>

                        <!-- BODY -->
                        <tbody>

                            @if($contacts->count() > 0)

                                @foreach($contacts as $contact)

                                <tr class="border-b hover:bg-gray-50 transition">

                                    <td class="px-4 py-3 font-medium">
                                        {{ $contact->contact_id }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $contact->contact_name }}
                                    </td>

                                    <td class="px-4 py-3 text-blue-600 break-all">
                                        {{ $contact->contact_email }}
                                    </td>

                                    <td class="px-4 py-3 max-w-xs truncate text-gray-600">
                                        {{ $contact->contact_message }}
                                    </td>

                                    <td class="px-4 py-3 text-gray-500 whitespace-nowrap">
                                        {{ $contact->created_at->format('d M Y') }}
                                    </td>

                                    <td class="px-4 py-3">

                                        <div class="flex flex-col sm:flex-row gap-2 sm:justify-center">

                                            <!-- VIEW -->
                                            <a href="{{ url('admin/contact/view/' . $contact->contact_id) }}"
                                                class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg text-xs hover:bg-blue-200 flex items-center justify-center gap-1">
                                                <i class="fa fa-eye"></i> View
                                            </a>

                                            <!-- DELETE -->
                                            <form action="{{ url('admin/contact/delete/' . $contact->contact_id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure?')">

                                                @csrf

                                                <button type="submit"
                                                    class="bg-red-100 text-red-600 px-3 py-1 rounded-lg text-xs hover:bg-red-200 w-full flex items-center justify-center gap-1">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                                @endforeach

                            @else

                                <tr>
                                    <td colspan="6" class="text-center py-10 text-gray-400">
                                        <i class="fa fa-inbox text-2xl mb-2"></i><br>
                                        No messages found
                                    </td>
                                </tr>

                            @endif

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>
</div>

</body>
</html>