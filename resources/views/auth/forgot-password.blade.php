<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - MyStore</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex min-h-screen">

        <!-- LEFT SIDE -->
        <div
            class="hidden md:flex w-1/2 bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex-col justify-center items-center p-12">
            <h1 class="text-4xl font-extrabold mb-4">MyStore</h1>
            <p class="text-lg text-center mb-8 opacity-90">
                Forgot your password? No worries, we’ll help you reset it.
            </p>
        </div>

        <!-- RIGHT SIDE -->
        <div class="flex w-full md:w-1/2 justify-center items-center p-6">

            <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl">

                <!-- Header -->
                <div class="text-center mb-6">
                    <h2 class="text-3xl font-bold text-gray-800">Forgot Password 🔒</h2>
                    <p class="text-gray-500 text-sm mt-2">
                        Enter your email to receive reset link
                    </p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 text-green-600 text-sm text-center">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- FORM -->
                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div class="relative">
                        <i class="fa fa-envelope absolute top-4 left-3 text-gray-400"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="Enter your email"
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">

                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                        Send Reset Link
                    </button>

                </form>

                <!-- Back to Login -->
                <p class="text-center text-gray-600 text-sm mt-6">
                    Remember your password?
                    <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">
                        Login
                    </a>
                </p>

            </div>
        </div>

    </div>

</body>

</html>