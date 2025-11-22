<div class="max-w-5xl mx-auto p-8 bg-white rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold mb-8 text-center">Company Settings</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="save" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-semibold mb-2">Company Name</label>
                <input type="text" wire:model="company_name" class="w-full border border-gray-300 rounded px-4 py-2" required>
            </div>
            <div>
                <label class="block font-semibold mb-2">Company Address</label>
                <textarea wire:model="company_address" rows="3" class="w-full border border-gray-300 rounded px-4 py-2" required></textarea>
            </div>
        </div>

        <div>
            <label class="block font-semibold mb-2">Company Logo (Optional)</label>
            <input type="file" wire:model="company_logo" accept="image/*" class="border rounded px-4 py-2">
            @if($company_logo ?? false)
                <div class="mt-3">
                    <img src="{{ is_string($company_logo) ? asset($company_logo) : $company_logo->temporaryUrl() }}" class="h-32 border rounded">
                </div>
            @endif
        </div>

        <div>
            <label class="block font-semibold mb-2">Bank Details</label>
            <textarea wire:model="bank_details" rows="6" class="w-full border border-gray-300 rounded px-4 py-2" required></textarea>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block font-semibold mb-2">Default Agent Commission (%)</label>
                <input type="number" step="0.01" wire:model="default_agent_commission" class="w-full border rounded px-4 py-2">
            </div>
            <div>
                <label class="block font-semibold mb-2">Default HST (%)</label>
                <input type="number" step="0.01" wire:model="default_hst" class="w-full border rounded px-4 py-2">
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-lg text-xl">
                Save Settings
            </button>
        </div>
    </form>
</div>