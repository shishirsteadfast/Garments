<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Setting;

class SettingsForm extends Component
{
    use WithFileUploads;

    public $company_name;
    public $company_address;
    public $company_logo;
    public $bank_details;
    public $default_agent_commission = 5.00;
    public $default_hst = 13.00;

    public function mount()
    {
        $setting = Setting::first();
        if ($setting) {
            $this->company_name = $setting->company_name;
            $this->company_address = $setting->company_address;
            $this->bank_details = $setting->bank_details;
            $this->default_agent_commission = $setting->default_agent_commission;
            $this->default_hst = $setting->default_hst;
        }
    }

    public function save()
    {
        $validated = $this->validate([
            'company_name' => 'required|string',
            'company_address' => 'required|string',
            'company_logo' => 'nullable|image|max:2048',
            'bank_details' => 'required|string',
            'default_agent_commission' => 'required|numeric',
            'default_hst' => 'required|numeric',
        ]);

        if ($this->company_logo) {
            $path = $this->company_logo->store('logos', 'public');
            $validated['company_logo'] = '/storage/' . $path;
        }

        Setting::updateOrCreate(['id' => 1], $validated);

        session()->flash('success', 'Settings saved successfully!');
    }

    public function render()
    {
        return view('livewire.settings-form')->layout('layouts.app');
    }
}