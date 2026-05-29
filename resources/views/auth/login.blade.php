<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - MyStore</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

  <!-- LEFT SIDE -->
  <div class="hidden md:flex w-1/2 bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex-col justify-center items-center p-12">
    <h1 class="text-4xl font-extrabold mb-4">MyStore</h1>
    <p class="text-lg text-center mb-8 opacity-90">
      Discover amazing products, exclusive deals.
    </p>
  </div>

  <!-- RIGHT SIDE -->
  <div class="flex w-full md:w-1/2 justify-center items-center p-6">

    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl">

      <!-- Header -->
      <div class="text-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Welcome Back 👋</h2>
      </div>

      <!-- FORM -->
      <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div class="relative">
          <i class="fa fa-envelope absolute top-4 left-3 text-gray-400"></i>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address"
            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Password -->
        <div class="relative">
          <i class="fa fa-lock absolute top-4 left-3 text-gray-400"></i>
          <input type="password" name="password" placeholder="Password"
            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Options -->
        <div class="flex justify-between items-center text-sm">
          <label class="flex items-center text-gray-600">
            <input type="checkbox" name="remember" class="mr-2 accent-blue-600"> Remember me
          </label>

          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline">
              Forgot Password?
            </a>
          @endif
        </div>

        <!-- Button -->
        <button type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
          Login
        </button>

      </form>

      <!-- Signup -->
      <p class="text-center text-gray-600 text-sm mt-6">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">
          Sign Up
        </a>
      </p>

    </div>
  </div>

</div>

</body>
</html>