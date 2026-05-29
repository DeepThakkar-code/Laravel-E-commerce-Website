<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile - MyStore</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 font-sans text-gray-800">

@include('user.header')

<!-- HEADER -->
<section class="bg-white border-b py-6">
  <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
    <div>
      <h1 class="text-2xl font-bold">My Profile</h1>
      <p class="text-sm text-gray-500">Manage your personal info, orders, and account settings</p>
    </div>
    <a href="{{ url('/products') }}" class="text-blue-600 font-medium hover:underline">
      Shop Now →
    </a>
  </div>
</section>

<!-- MAIN CONTENT -->
<main class="max-w-7xl mx-auto px-4 py-10">

  <div class="grid lg:grid-cols-12 gap-8">

    <!-- LEFT: USER INFO -->
    <div class="lg:col-span-4 space-y-6">

      <!-- Profile Card -->
      <div class="bg-white rounded-2xl shadow-sm p-6 text-center">
        <div class="relative w-32 h-32 mx-auto mb-4 flex items-center justify-center bg-gray-200 rounded-full text-gray-400 text-3xl font-bold">
          JD
          <button class="absolute bottom-0 right-0 bg-blue-500 text-white p-2 rounded-full shadow-md hover:bg-blue-600 transition">
            <i class="fa fa-camera"></i>
          </button>
        </div>

        <h2 class="text-xl font-semibold">John Doe</h2>
        <p class="text-gray-500 text-sm">john@example.com</p>

        <div class="flex justify-center gap-4 mt-4 text-sm text-gray-600">
          <div>
            <p class="font-bold">0</p>
            <p>Orders</p>
          </div>
          <div>
            <p class="font-bold">0</p>
            <p>Wishlist</p>
          </div>
          <div>
            <p class="font-bold">0</p>
            <p>Addresses</p>
          </div>
        </div>
      </div>

      <!-- Account Settings -->
      <div class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
        <h3 class="font-semibold text-lg">Account Settings</h3>

        <button class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100 transition flex items-center gap-3">
          <i class="fa fa-key text-blue-500"></i> Change Password
        </button>

        <button class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100 transition flex items-center gap-3">
          <i class="fa fa-envelope text-green-500"></i> Update Email
        </button>

        <button class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100 transition flex items-center gap-3">
          <i class="fa fa-bell text-yellow-500"></i> Notification Preferences
        </button>
      </div>

    </div>

    <!-- RIGHT: PROFILE DETAILS -->
    <div class="lg:col-span-8 space-y-6">

      <!-- Personal Info -->
      <div class="bg-white rounded-2xl shadow-sm p-6">
        <h3 class="text-lg font-semibold mb-4">Personal Information</h3>
        <form class="space-y-4">

          <div class="grid md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium mb-1">First Name</label>
              <input type="text" placeholder="John"
                     class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none">
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Last Name</label>
              <input type="text" placeholder="Doe"
                     class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none">
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" placeholder="john@example.com"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none">
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">Phone Number</label>
            <input type="text" placeholder="+91 98765 43210"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none">
          </div>

          <button type="submit"
                  class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold mt-2 transition">
            Save Changes
          </button>

        </form>
      </div>

      <!-- Shipping Addresses -->
      <div class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
        <h3 class="text-lg font-semibold">Shipping Addresses</h3>

        <div class="grid md:grid-cols-2 gap-4">
          <div class="border p-4 rounded-lg hover:shadow-md transition">
            <p class="font-medium">Home</p>
            <p class="text-gray-500 text-sm">123, Main Street, City, Country</p>
            <button class="text-blue-600 text-sm hover:underline mt-2">Edit</button>
          </div>

          <div class="border p-4 rounded-lg hover:shadow-md transition">
            <p class="font-medium">Office</p>
            <p class="text-gray-500 text-sm">456, Corporate Avenue, City, Country</p>
            <button class="text-blue-600 text-sm hover:underline mt-2">Edit</button>
          </div>
        </div>

        <button class="mt-3 bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg font-medium transition">
          Add New Address
        </button>
      </div>

    </div>

  </div>

</main>

@include('user.footer')

</body>
</html>