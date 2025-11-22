<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\PurchaseOrder;

class PurchaseOrderList extends Component
{
    public function render()
    {
        $pos = PurchaseOrder::with(['buyer', 'vendor'])->latest()->paginate(10);
        return view('livewire.purchase-order-list', compact('pos'))->layout('layouts.app');
    }
}