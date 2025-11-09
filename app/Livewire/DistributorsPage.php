<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Distributor;

class DistributorsPage extends Component
{
    public function render()
    {
        $distributors = Distributor::withCount('items')->get();

        return view('livewire.distributors-page', [
            'distributors' => $distributors,
        ])->layout('layouts.app');
    }
}
