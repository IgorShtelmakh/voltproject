<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Distributors</h2>

        <div class="grid gap-6" style="grid-template-columns: repeat(4, minmax(0, 1fr));">
            @foreach($distributors as $distributor)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <img src="{{ $distributor->picture_url ?: 'https://placehold.co/400x300/1f2937/9ca3af?text=No+Image' }}" alt="{{ $distributor->title }}" class="w-full h-48 object-cover rounded-md mb-4" onerror="this.src='https://placehold.co/400x300/1f2937/9ca3af?text=No+Image'">

                        <h3 class="font-semibold text-lg text-gray-900 dark:text-gray-100 mb-2">{{ $distributor->title }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-500 mb-4">{{ $distributor->items_count }} offers</p>

                        <a href="{{ route('offers', ['distributor_id' => $distributor->id]) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            Show Offers
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
