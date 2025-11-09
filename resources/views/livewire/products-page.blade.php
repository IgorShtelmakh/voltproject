<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Products</h2>

        <div class="flex gap-6">
            <!-- Filters Sidebar (1/4 width) -->
            <div class="w-1/4">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Filters</h3>

                    <div class="space-y-4">
                        <div>
                            <label for="manufacturer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Manufacturer</label>
                            <select wire:model.live="manufacturer_id" id="manufacturer" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm w-full">
                                <option value="">All Manufacturers</option>
                                @foreach($manufacturers as $manufacturer)
                                    <option value="{{ $manufacturer->id }}">{{ $manufacturer->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="distributor" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Distributor</label>
                            <select wire:model.live="distributor_id" id="distributor" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm w-full">
                                <option value="">All Distributors</option>
                                @foreach($distributors as $distributor)
                                    <option value="{{ $distributor->id }}">{{ $distributor->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid (3/4 width, 3 columns) -->
            <div class="w-3/4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($products as $product)
                        <a href="{{ route('product.detail', $product) }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg hover:shadow-lg transition-shadow">
                            <div class="p-4">
                                <img src="{{ $product->picture_url ?: 'https://placehold.co/400x300/1f2937/9ca3af?text=No+Image' }}" alt="{{ $product->title }}" class="w-full h-48 object-cover rounded-md mb-4" onerror="this.src='https://placehold.co/400x300/1f2937/9ca3af?text=No+Image'">

                                <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $product->title }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ $product->manufacturer->title }}</p>
                                @if($product->min_price && $product->max_price)
                                    <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                        ${{ number_format($product->min_price, 2) }} - ${{ number_format($product->max_price, 2) }}
                                    </p>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full text-center py-12 text-gray-500 dark:text-gray-400">
                            No products found.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
