<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Distributor;

class HomePage extends Component
{
    public function render()
    {
        // Top 10 products (by number of offers)
        $topProducts = Product::withCount('items')
            ->orderBy('items_count', 'desc')
            ->take(10)
            ->get();

        // Top 5 distributors (by number of offers)
        $topDistributors = Distributor::withCount('items')
            ->orderBy('items_count', 'desc')
            ->take(5)
            ->get();

        return view('livewire.home-page', [
            'topProducts' => $topProducts,
            'topDistributors' => $topDistributors,
        ])->layout('layouts.app');
    }
}
