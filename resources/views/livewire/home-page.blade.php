<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Top Products Section -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Top Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach($topProducts as $product)
                    <a href="{{ route('product.detail', $product) }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg hover:shadow-lg transition-shadow">
                        <div class="p-4">
                            <img src="{{ $product->picture_url ?: 'https://placehold.co/400x300/1f2937/9ca3af?text=No+Image' }}" alt="{{ $product->title }}" class="w-full h-48 object-cover rounded-md mb-4" onerror="this.src='https://placehold.co/400x300/1f2937/9ca3af?text=No+Image'">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $product->title }}</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $product->manufacturer->title }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">{{ $product->items_count }} offers</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Top Distributors Section -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Top Distributors</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach($topDistributors as $distributor)
                    <a href="{{ route('offers', ['distributor_id' => $distributor->id]) }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg hover:shadow-lg transition-shadow">
                        <div class="p-4">
                            <img src="{{ $distributor->picture_url ?: 'https://placehold.co/400x300/1f2937/9ca3af?text=No+Image' }}" alt="{{ $distributor->title }}" class="w-full h-48 object-cover rounded-md mb-4" onerror="this.src='https://placehold.co/400x300/1f2937/9ca3af?text=No+Image'">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $distributor->title }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">{{ $distributor->items_count }} offers</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
