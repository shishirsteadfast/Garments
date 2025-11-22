<div class="max-w-4xl mx-auto p-8 bg-white rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold mb-8 text-center">Size Ratio Management</h2>

    <form wire:submit.prevent="save" class="mb-8 bg-gray-50 p-6 rounded-lg">
        <div class="grid grid-cols-3 gap-4">
            <input type="text" wire:model="name" placeholder="Size Name (e.g. S, XL)" class="border rounded px-4 py-2" required>
            <input type="number" wire:model="ratio" placeholder="Ratio" min="1" class="border rounded px-4 py-2" required>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded">
                {{ $editingId ? 'Update' : 'Add Size' }}
            </button>
        </div>
    </form>

    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="border border-gray-300 px-6 py-3">Size</th>
                <th class="border border-gray-300 px-6 py-3">Ratio</th>
                <th class="border border-gray-300 px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sizes as $size)
            <tr class="hover:bg-gray-50">
                <td class="border border-gray-300 px-6 py-3 text-center font-bold">{{ $size->name }}</td>
                <td class="border border-gray-300 px-6 py-3 text-center">{{ $size->ratio }}</td>
                <td class="border border-gray-300 px-6 py-3 text-center space-x-3">
                    <button wire:click="edit({{ $size->id }})" class="text-blue-600 hover:underline">Edit</button>
                    <button wire:click="delete({{ $size->id }})" onclick="return confirm('Sure?')" class="text-red-600 hover:underline">Delete</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>