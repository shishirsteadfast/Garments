<div class="max-w-5xl mx-auto p-8 bg-white rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold mb-8">Buyer Management</h2>

    <form wire:submit.prevent="save" class="mb-8">
        <div class="grid grid-cols-2 gap-6">
            <input type="text" wire:model="name" placeholder="Buyer Name" class="border rounded px-4 py-2" required>
            <textarea wire:model="address" placeholder="Address" rows="3" class="border rounded px-4 py-2" required></textarea>
        </div>
        <button type="submit" class="mt-4 bg-blue-600 text-white px-8 py-3 rounded">Add Buyer</button>
    </form>

    <table class="w-full border">
        <thead class="bg-gray-800 text-white">
            <tr><th class="p-4">Name</th><th class="p-4">Address</th></tr>
        </thead>
        <tbody>
            @foreach($buyers as $b)
            <tr class="border-b">
                <td class="p-4">{{ $b->name }}</td>
                <td class="p-4">{{ $b->address }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>