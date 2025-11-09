<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Manufacturer;

class ManufacturersPage extends Component
{
    public function render()
    {
        $manufacturers = Manufacturer::withCount('products')->get();

        return view('livewire.manufacturers-page', [
            'manufacturers' => $manufacturers,
        ])->layout('layouts.app');
    }
}
