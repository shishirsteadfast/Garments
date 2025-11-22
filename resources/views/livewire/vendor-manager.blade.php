<div class="max-w-6xl mx-auto p-8 bg-white rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold mb-8 text-center">Vendor Management</h2>

    <form wire:submit.prevent="save" class="bg-gray-50 p-6 rounded-lg mb-8">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block font-bold mb-2">Vendor Name</label>
                <input type="text" wire:model="name" class="w-full border rounded px-4 py-2" required>
            </div>
            <div>
                <label class="block font-bold mb-2">Factory Address</label>
                <textarea wire:model="factory_address" rows="3" class="w-full border rounded px-4 py-2" required></textarea>
            </div>
            <div>
                <label class="block font-bold mb-2">Contact Person</label>
                <input type="text" wire:model="contact_person" class="w-full border rounded px-4 py-2">
            </div>
            <div>
                <label class="block font-bold mb-2">Phone</label>
                <input type="text" wire:model="phone" class="w-full border rounded px-4 py-2">
            </div>
        </div>
        <div class="mt-6 text-center">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-lg text-xl">
                {{ $editingId ? 'Update Vendor' : 'Add Vendor' }}
            </button>
        </div>
    </form>

    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="border p-4">Vendor Name</th>
                <th class="border p-4">Factory Address</th>
                <th class="border p-4">Contact</th>
                <th class="border p-4">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vendors as $v)
            <tr class="hover:bg-gray-50">
                <td class="border p-4 font-bold">{{ $v->name }}</td>
                <td class="border p-4">{{ $v->factory_address }}</td>
                <td class="border p-4">{{ $v->contact_person }}<br>{{ $v->phone }}</td>
                <td class="border p-4 text-center space-x-3">
                    <button wire:click="edit({{ $v->id }})" class="text-blue-600 hover:underline">Edit</button>
                    <button wire:click="delete({{ $v->id }})" onclick="return confirm('Delete?')" class="text-red-600 hover:underline">Delete</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>