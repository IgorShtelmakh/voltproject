<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Offers</h2>

        <div class="flex gap-6">
            <!-- Filters Sidebar (1/4 width) -->
            <div class="w-1/4">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Filters</h3>

                    <div class="space-y-4">
                        <div>
                            <label for="manufacturer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Manufacturer</label>
                            <select wire:model.live="manufacturer_id" id="manufacturer" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm w-full">
                                <option value="">All</option>
                                @foreach($manufacturers as $manufacturer)
                                    <option value="{{ $manufacturer->id }}">{{ $manufacturer->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="distributor" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Distributor</label>
                            <select wire:model.live="distributor_id" id="distributor" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm w-full">
                                <option value="">All</option>
                                @foreach($distributors as $distributor)
                                    <option value="{{ $distributor->id }}">{{ $distributor->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="min_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Min Price</label>
                            <input wire:model.live="min_price" type="number" step="0.01" id="min_price" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm w-full">
                        </div>

                        <div>
                            <label for="max_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Max Price</label>
                            <input wire:model.live="max_price" type="number" step="0.01" id="max_price" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm w-full">
                        </div>

                        <div>
                            <label for="min_availability" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Min Stock</label>
                            <input wire:model.live="min_availability" type="number" id="min_availability" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm w-full">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Offers Grid (3/4 width, 3 columns) -->
            <div class="w-3/4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($items as $item)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                            <div class="p-4">
                                <img src="{{ $item->product->picture_url ?: 'https://placehold.co/400x300/1f2937/9ca3af?text=No+Image' }}" alt="{{ $item->product->title }}" class="w-full h-48 object-cover rounded-md mb-4" onerror="this.src='https://placehold.co/400x300/1f2937/9ca3af?text=No+Image'">

                                <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $item->product->title }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">{{ $item->product->manufacturer->title }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">at {{ $item->distributor->title }}</p>
                                <p class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-2">${{ number_format($item->price, 2) }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-500 mb-4">Stock: {{ $item->availability }}</p>

                                <a href="{{ $item->url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    View Offer
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 text-gray-500 dark:text-gray-400">
                            No offers found.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
