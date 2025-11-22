<?php
// app/Livewire/CreatePurchaseOrder.php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Buyer;
use App\Models\Vendor;
use App\Models\PurchaseOrder;
use App\Models\PoBreakdown;
use App\Models\Setting;

class CreatePurchaseOrder extends Component
{
    use WithFileUploads;

    public $buyers, $vendors;
    public $buyer_id, $vendor_id, $style_no, $description = '';
    public $fabric_details = '', $season = 'SUMMER 2025', $shipment_date;
    public $packing_instruction = '08 Pcs Blister in each AOP and 04 Blister in each Export Carton.';

    public $use_custom_sizes = false;
    public $selected_sizes = ['S', 'M', 'L', 'XL', 'XXL']; // ডিফল্ট
    public $available_sizes = [
        'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL',
        '28', '30', '32', '34', '36', '38', '40',
        '6M', '9M', '12M', '18M', '24M', '2', '4', '6', '8', '10', '12', '14'
    ];

    public $breakdowns = [];

    public $total_pcs = 0;
    public $total_amount = 0;

    public function mount()
    {
        $this->buyers = Buyer::all();
        $this->vendors = Vendor::all();
        $this->addColorRow();
    }

    public function addColorRow()
    {
        $sizes = $this->getActiveSizes();
        $qtyArray = array_fill_keys($sizes, 0);

        $this->breakdowns[] = [
            'color_aop' => '',
            'price_per_pc' => 1.90,
            'size_quantities' => $qtyArray,
            'images' => []
        ];
    }

    public function removeColorRow($index)
    {
        unset($this->breakdowns[$index]);
        $this->breakdowns = array_values($this->breakdowns);
    }

    public function updated($property)
    {
        $this->calculateTotals();
    }

    public function updatedUseCustomSizes()
    {
        $this->resetTable();
    }

    public function updatedSelectedSizes()
    {
        $this->resetTable();
    }

    private function resetTable()
    {
        $this->breakdowns = [];
        $this->addColorRow();
    }

    private function getActiveSizes()
    {
        return $this->use_custom_sizes ? $this->selected_sizes : ['S', 'M', 'L', 'XL', 'XXL'];
    }

    public function calculateTotals()
    {
        $total_pcs = 0;
        $total_amount = 0.0;

        foreach ($this->breakdowns as $i => $row) {
            $color_total = 0;
            foreach ($row['size_quantities'] as $qty) {
                $color_total += intval($qty);
            }
            $this->breakdowns[$i]['total_per_color'] = $color_total;
            $total_pcs += $color_total;
            $total_amount += $color_total * floatval($row['price_per_pc'] ?? 0);
        }

        $this->total_pcs = $total_pcs;
        $this->total_amount = number_format($total_amount, 2, '.', '');
    }

    public function save()
    {
        $this->validate([
            'buyer_id' => 'required',
            'vendor_id' => 'required',
            'style_no' => 'required',
            'description' => 'required',
        ]);

        $po = PurchaseOrder::create([
            'buyer_id' => $this->buyer_id,
            'vendor_id' => $this->vendor_id,
            'po_number' => 'PO/' . now()->format('y') . '/' . str_pad(PurchaseOrder::count() + 1, 4, '0', STR_PAD_LEFT),
            'po_date' => now(),
            'style_no' => $this->style_no,
            'description' => $this->description,
            'fabric_details' => $this->fabric_details,
            'season' => $this->season,
            'shipment_date' => $this->shipment_date,
            'packing_instruction' => $this->packing_instruction,
            'total_pcs' => $this->total_pcs,
            'total_amount' => $this->total_amount,
        ]);

        $sizes = $this->getActiveSizes();

        foreach ($this->breakdowns as $row) {
            $images = [];
            foreach ($row['images'] ?? [] as $img) {
                $images[] = $img->store('aop', 'public');
            }

            PoBreakdown::create([
                'purchase_order_id' => $po->id,
                'color_aop' => $row['color_aop'],
                'price_per_pc' => $row['price_per_pc'],
                'size_quantities' => json_encode($row['size_quantities']),
                'total_per_color' => $row['total_per_color'],
                'images' => json_encode($images),
                'custom_sizes' => $this->use_custom_sizes ? json_encode($sizes) : null,
            ]);
        }

        return redirect()->route('po.pdf', $po->id)->with('success', 'PO Created!');
    }

    public function render()
    {
        $this->calculateTotals();
        return view('livewire.create-purchase-order')->layout('layouts.app');
    }
}