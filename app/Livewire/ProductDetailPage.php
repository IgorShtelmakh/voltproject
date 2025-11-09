<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class ProductDetailPage extends Component
{
    public Product $product;

    public function mount(Product $product)
    {
        $this->product = $product->load('manufacturer', 'items.distributor');
    }

    public function render()
    {
        return view('livewire.product-detail-page')->layout('layouts.app');
    }
}
