<!-- Mobile Toggle Button -->
<button onclick="toggleSidebar()" class="md:hidden fixed top-4 left-4 z-50 bg-gray-900 text-white p-2 rounded">
    ☰
</button>

<!-- Sidebar -->
<aside id="sidebar"
    class="fixed md:static top-0 left-0 h-full w-64 bg-gray-900 text-white flex flex-col transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40">

    <!-- Logo -->
    <div class="p-6 text-2xl font-bold border-b border-gray-700">
        MyStore Admin
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-3 text-sm">

        <a href="{{ url('admin/adminpanel') }}"
            class="flex items-center gap-3 p-3 rounded-lg bg-gray-800 hover:bg-gray-700">
            <i class="fa fa-home"></i> Dashboard
        </a>

        <a href="{{ url('admin/products') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-800">
            <i class="fa fa-box"></i> Products
        </a>

        <a href="{{ url('admin/categories') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-800">
            <i class="fa fa-layer-group"></i> Categories
        </a>

        <a href="{{ url('admin/user') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-800">
            <i class="fa fa-users"></i> Users
        </a>

        <!-- ✅ NEW FAQ SECTION -->
        <a href="{{ url('admin/faqs') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-800">
            <i class="fa fa-question-circle"></i> FAQ
        </a>

    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-gray-700">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-lg font-semibold transition mb-3">
                Logout
            </button>
        </form>
    </div>
</aside>

<!-- Overlay for mobile -->
<div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black bg-opacity-50 hidden z-30 md:hidden"></div>

<!-- Script -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>