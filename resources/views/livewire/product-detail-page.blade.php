<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Product Details -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <img src="{{ $product->picture_url ?: 'https://placehold.co/600x450/1f2937/9ca3af?text=No+Image' }}" alt="{{ $product->title }}" class="w-full rounded-lg" onerror="this.src='https://placehold.co/600x450/1f2937/9ca3af?text=No+Image'">
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $product->title }}</h1>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Manufacturer:</span>
                            <p class="text-lg text-gray-900 dark:text-gray-100">{{ $product->manufacturer->title }}</p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">EAN:</span>
                            <p class="text-lg text-gray-900 dark:text-gray-100">{{ $product->ean }}</p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Available Offers:</span>
                            <p class="text-lg text-gray-900 dark:text-gray-100">{{ $product->items->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Offers List -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Available Offers</h2>
            <div class="space-y-4">
                @forelse($product->items->sortBy('price') as $item)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="mb-4 md:mb-0">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $item->distributor->title }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-500 mt-1">Stock: {{ $item->availability }} units</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">${{ number_format($item->price, 2) }}</p>
                                </div>
                                <a href="{{ $item->url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    View Offer
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                        No offers available for this product.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
