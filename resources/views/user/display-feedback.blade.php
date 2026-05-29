<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Feedback - MyStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    {{-- Header --}}
    @include('user.header')

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4 shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-5xl mx-auto mt-10 px-4">

        <div class="bg-white shadow-lg rounded-lg p-6">

            <h2 class="text-2xl font-bold mb-6 border-b pb-2">
                Customer Feedback
            </h2>

            {{-- If no feedback --}}
            @if($feedbacks->isEmpty())
                <p class="text-gray-500">No feedback available.</p>
            @endif

            {{-- Feedback List --}}
            @foreach($feedbacks as $item)
                <div class="border-b py-4">

                    <!-- ⭐ Rating -->
                    <div class="flex items-center gap-1 text-yellow-400 text-lg">
                        @for($i = 1; $i <= $item->feedback_rating; $i++)
                            ★
                        @endfor

                        @for($i = $item->feedback_rating + 1; $i <= 5; $i++)
                            <span class="text-gray-300">★</span>
                        @endfor
                    </div>

                    <!-- Feedback Text -->
                    <p class="text-gray-700 mt-2">
                        {{ $item->feedback_details }}
                    </p>

                    <!-- Date -->
                    <p class="text-xs text-gray-400 mt-1">
                        {{ \Carbon\Carbon::parse($item->feedback_date)->format('d M Y') }}
                    </p>

                </div>
            @endforeach

        </div>

    </div>

    {{-- Footer --}}
    @include('user.footer')

</body>

</html>