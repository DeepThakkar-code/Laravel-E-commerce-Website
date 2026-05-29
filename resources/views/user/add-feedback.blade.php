<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Feedback - MyStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    {{-- Header --}}
    @include('user.header')

    <main class="max-w-4xl mx-auto mt-10 px-4">

        <div class="bg-white shadow-lg rounded-lg p-6">

            <h2 class="text-2xl font-bold mb-2 border-b pb-2">
                Share Your Experience
            </h2>

            <p class="text-gray-500 text-sm mb-4">
                Your feedback helps us improve our service.
            </p>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ url('add-feedback-process') }}" method="POST" class="space-y-5">
                @csrf

                <!-- ⭐ Rating -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Rate Your Experience
                    </label>

                    <div class="flex flex-row-reverse justify-end gap-1">

                        @for($i = 5; $i >= 1; $i--)
                            <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}"
                                class="hidden peer"
                                {{ old('rating') == $i ? 'checked' : '' }} required>

                            <label for="star{{ $i }}"
                                aria-label="{{ $i }} star"
                                class="text-3xl text-gray-300 cursor-pointer
                                       peer-checked:text-yellow-400
                                       hover:text-yellow-400 transition">
                                ★
                            </label>
                        @endfor

                    </div>

                    @error('rating')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Feedback -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Your Feedback
                    </label>

                    <textarea name="details" rows="4"
                        minlength="10" maxlength="500"
                        class="w-full border p-3 rounded focus:ring-2 focus:ring-blue-500"
                        placeholder="Write your feedback..." required>{{ old('details') }}</textarea>

                    <p class="text-xs text-gray-400 mt-1">
                        Minimum 10 characters, maximum 500 characters
                    </p>

                    @error('details')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex flex-col md:flex-row gap-3">

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full bg-yellow-400 hover:bg-yellow-500 py-2 rounded font-semibold transition"
                        onclick="this.disabled=true; this.innerText='Submitting...'; this.form.submit();">
                        Submit Feedback
                    </button>

                    <!-- View Feedback -->
                    <a href="{{ url('display-feedback') }}"
                        class="w-full text-center bg-gray-800 text-white hover:bg-gray-900 py-2 rounded font-semibold transition">
                        View Feedback
                    </a>

                </div>

            </form>

        </div>

    </main>

    {{-- Footer --}}
    @include('user.footer')

</body>

</html>