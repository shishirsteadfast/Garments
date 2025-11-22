<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Vendor;

class VendorManager extends Component
{
    public $name = '';
    public $factory_address = '';
    public $contact_person = '';
    public $phone = '';
    public $editingId = null;

    protected $rules = [
        'name' => 'required|string|max:255',
        'factory_address' => 'required|string',
        'contact_person' => 'nullable|string',
        'phone' => 'nullable|string',
    ];

    public function save()
    {
        $this->validate();

        Vendor::updateOrCreate(
            ['id' => $this->editingId],
            [
                'name' => $this->name,
                'factory_address' => $this->factory_address,
                'contact_person' => $this->contact_person,
                'phone' => $this->phone,
            ]
        );

        $this->reset();
        session()->flash('success', $this->editingId ? 'Vendor updated!' : 'Vendor added!');
    }

    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        $this->editingId = $id;
        $this->name = $vendor->name;
        $this->factory_address = $vendor->factory_address;
        $this->contact_person = $vendor->contact_person;
        $this->phone = $vendor->phone;
    }

    public function delete($id)
    {
        Vendor::findOrFail($id)->delete();
        session()->flash('success', 'Vendor deleted!');
    }

    public function render()
    {
        $vendors = Vendor::all();
        return view('livewire.vendor-manager', compact('vendors'))->layout('layouts.app');
    }
}