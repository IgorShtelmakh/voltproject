<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Url;
use App\Models\Item;
use App\Models\Manufacturer;
use App\Models\Distributor;

class OffersPage extends Component
{
    #[Url]
    public $manufacturer_id = '';

    #[Url]
    public $distributor_id = '';

    #[Url]
    public $min_price = '';

    #[Url]
    public $max_price = '';

    #[Url]
    public $min_availability = '';

    public function render()
    {
        $query = Item::with('product.manufacturer', 'distributor');

        if ($this->manufacturer_id) {
            $query->whereHas('product', function ($q) {
                $q->where('manufacturer_id', $this->manufacturer_id);
            });
        }

        if ($this->distributor_id) {
            $query->where('distributor_id', $this->distributor_id);
        }

        if ($this->min_price) {
            $query->where('price', '>=', $this->min_price);
        }

        if ($this->max_price) {
            $query->where('price', '<=', $this->max_price);
        }

        if ($this->min_availability) {
            $query->where('availability', '>=', $this->min_availability);
        }

        $items = $query->get();
        $manufacturers = Manufacturer::all();
        $distributors = Distributor::all();

        return view('livewire.offers-page', [
            'items' => $items,
            'manufacturers' => $manufacturers,
            'distributors' => $distributors,
        ])->layout('layouts.app');
    }
}
