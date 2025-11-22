<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\SizeRatio;

class SizeManager extends Component
{
    public $name = '';
    public $ratio = 1;
    public $editingId = null;

    protected $rules = [
        'name' => 'required|string|unique:size_ratios,name',
        'ratio' => 'required|integer|min:1',
    ];

    public function save()
    {
        $this->validate();

        SizeRatio::updateOrCreate(
            ['id' => $this->editingId],
            [
                'name' => strtoupper($this->name),
                'ratio' => $this->ratio,
                'display_order' => $this->editingId ? SizeRatio::find($this->editingId)->display_order : SizeRatio::max('display_order') + 1,
            ]
        );

        $this->reset('name', 'ratio', 'editingId');
        session()->flash('success', 'Size saved!');
    }

    public function edit($id)
    {
        $size = SizeRatio::findOrFail($id);
        $this->editingId = $id;
        $this->name = $size->name;
        $this->ratio = $size->ratio;
    }

    public function delete($id)
    {
        SizeRatio::findOrFail($id)->delete();
        session()->flash('success', 'Size deleted!');
    }

    public function render()
    {
        $sizes = SizeRatio::orderBy('display_order')->get();
        return view('livewire.size-manager', compact('sizes'))->layout('layouts.app');
    }
}