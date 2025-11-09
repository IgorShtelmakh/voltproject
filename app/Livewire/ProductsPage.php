<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Url;
use App\Models\Product;
use App\Models\Manufacturer;
use App\Models\Distributor;

class ProductsPage extends Component
{
    #[Url]
    public $manufacturer_id = '';

    #[Url]
    public $distributor_id = '';

    public function render()
    {
        $query = Product::with('manufacturer', 'items');

        if ($this->manufacturer_id) {
            $query->where('manufacturer_id', $this->manufacturer_id);
        }

        if ($this->distributor_id) {
            $query->whereHas('items', function ($q) {
                $q->where('distributor_id', $this->distributor_id);
            });
        }

        $products = $query->get();

        // Calculate price range for each product
        $products = $products->map(function ($product) {
            $prices = $product->items->pluck('price');
            $product->min_price = $prices->min();
            $product->max_price = $prices->max();
            return $product;
        });

        $manufacturers = Manufacturer::all();
        $distributors = Distributor::all();

        return view('livewire.products-page', [
            'products' => $products,
            'manufacturers' => $manufacturers,
            'distributors' => $distributors,
        ])->layout('layouts.app');
    }
}
