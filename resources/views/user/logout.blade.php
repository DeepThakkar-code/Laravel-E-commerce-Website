<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logout - MyStore</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans flex items-center justify-center min-h-screen">

  <div class="bg-white rounded-2xl shadow-xl p-10 text-center max-w-md w-full">

    <!-- Success Icon -->
    <i class="fas fa-check-circle text-green-500 text-6xl mb-6"></i>

    <!-- Message -->
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Logged Out Successfully</h1>
    <p class="text-gray-500 mb-6">You have been safely logged out of your MyStore account.</p>


    <!-- Actions -->
    <div class="flex flex-col space-y-3">
      <a href="{{ url('login') }}"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition">
        Login Again
      </a>

      <a href="{{ url('home') }}"
        class="w-full border border-gray-300 hover:bg-gray-100 text-gray-700 py-3 rounded-lg font-semibold transition">
        Go to Home
      </a>
    </div>

  </div>

  <!-- ✅ Auto Redirect (Optional) -->
  <script>
    setTimeout(() => {
      window.location.href = "{{ url('login') }}";
    }, 3000);
  </script>

</body>

</html>