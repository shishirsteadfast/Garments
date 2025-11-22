<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Buyer;

class BuyerManager extends Component
{
    public $name = '';
    public $address = '';

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'address' => 'required',
        ]);

        Buyer::create([
            'name' => $this->name,
            'address' => $this->address,
        ]);

        $this->reset();
        session()->flash('success', 'Buyer added!');
    }

    public function render()
    {
        $buyers = Buyer::all();
        return view('livewire.buyer-manager', compact('buyers'))->layout('layouts.app');
    }
}