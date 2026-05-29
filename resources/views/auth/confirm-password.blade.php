<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirm Password - MyStore</title>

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
    <p class="text-lg text-center opacity-90">
      Secure your account before continuing.
    </p>
  </div>

  <!-- RIGHT SIDE -->
  <div class="flex w-full md:w-1/2 justify-center items-center p-6">

    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl">

      <!-- Header -->
      <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Confirm Password 🔐</h2>
        <p class="text-sm text-gray-500 mt-2">
          This is a secure area. Please confirm your password.
        </p>
      </div>

      <!-- FORM -->
      <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div class="relative">
          <i class="fa fa-lock absolute top-4 left-3 text-gray-400"></i>
          <input type="password" name="password" placeholder="Enter your password"
            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            required autocomplete="current-password">

          @error('password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Button -->
        <button type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
          Confirm Password
        </button>

      </form>

    </div>
  </div>

</div>

</body>
</html>