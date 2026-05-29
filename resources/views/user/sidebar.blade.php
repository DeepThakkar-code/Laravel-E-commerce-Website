<aside class="hidden md:block md:col-span-3">
  <div class="bg-white p-5 rounded-xl shadow-sm sticky top-20 space-y-6">

    <!-- Title -->
    <h2 class="text-lg font-semibold border-b pb-2">Filters</h2>

    <!-- CATEGORY -->
    <div>
      <p class="font-medium mb-3 text-gray-700">Category</p>

      <div class="space-y-2">
        @foreach ($fetchp as $category)
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="category[]" value="{{ $category->category_id }}">
            <span>{{ $category->category_name }}</span>
          </label>
        @endforeach
      </div>
    </div>

    <!-- PRICE (STATIC SIMPLE) -->
    <div>
      <p class="font-medium mb-3 text-gray-700">Price</p>

      <input 
        type="range" 
        min="0" 
        max="10000" 
        value="10000"
        class="w-full"
      >

      <div class="flex justify-between text-xs text-gray-500 mt-1">
        <span>₹0</span>
        <span>₹10000</span>
      </div>
    </div>

    <!-- RATING -->
    <div>
      <p class="font-medium mb-3 text-gray-700">Rating</p>

      <label class="flex items-center gap-2 text-sm cursor-pointer">
        <input type="radio" name="rating" value="4">
        ★★★★ & above
      </label>

      <label class="flex items-center gap-2 text-sm cursor-pointer">
        <input type="radio" name="rating" value="3">
        ★★★ & above
      </label>
    </div>

    <!-- CLEAR -->
    <button 
      type="reset"
      class="w-full border py-2 rounded-lg text-sm"
    >
      Clear Filters
    </button>

  </div>
</aside>