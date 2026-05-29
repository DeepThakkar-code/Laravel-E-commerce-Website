<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex h-screen">

    @include('admin.sidebar')

    <div class="flex-1 p-6">

        <h1 class="text-2xl font-bold mb-4">View Message</h1>

        <div class="bg-white p-6 rounded shadow space-y-4">

            <div>
                <strong>ID:</strong>
                <p>{{ $contact->contact_id }}</p>
            </div>

            <div>
                <strong>Name:</strong>
                <p>{{ $contact->contact_name }}</p>
            </div>

            <div>
                <strong>Email:</strong>
                <p>{{ $contact->contact_email }}</p>
            </div>

            <div>
                <strong>Message:</strong>
                <p>{{ $contact->contact_message }}</p>
            </div>

            <div>
                <strong>Date:</strong>
                <p>{{ $contact->created_at->format('d M Y') }}</p>
            </div>

            <a href="{{ url('admin/contact') }}"
               class="inline-block mt-4 text-blue-600 hover:underline">
               ← Back
            </a>

        </div>

    </div>
</div>

</body>
</html>