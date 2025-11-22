<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\{PurchaseOrder, Invoice, Setting};

class ShowPurchaseOrder extends Component
{
    public $po;

    public function mount($id)
    {
        $this->po = PurchaseOrder::with(['breakdowns', 'buyer', 'vendor', 'invoice'])->findOrFail($id);
    }

    public function generateInvoice()
    {
        if ($this->po->invoice) return;

        $setting = Setting::first();
        $commission_percent = $setting->default_agent_commission ?? 5.00;
        $hst_percent = $setting->default_hst ?? 13.00;

        $commission_amount = $this->po->total_amount * ($commission_percent / 100);
        $hst_amount = ($this->po->total_amount + $commission_amount) * ($hst_percent / 100);
        $net_amount = $this->po->total_amount + $commission_amount + $hst_amount;

        Invoice::create([
            'purchase_order_id' => $this->po->id,
            'invoice_number' => 'SGI/' . now()->format('Y') . '/' . str_pad(Invoice::count() + 1, 3, '0', STR_PAD_LEFT),
            'invoice_date' => now(),
            'agent_commission_percent' => $commission_percent,
            'agent_commission_amount' => $commission_amount,
            'hst_percent' => $hst_percent,
            'hst_amount' => $hst_amount,
            'net_amount' => $net_amount,
        ]);

        session()->flash('success', 'Proforma Invoice Generated!');
        $this->po->refresh();
    }

    public function render()
    {
        return view('livewire.show-purchase-order')->layout('layouts.app');
    }
}