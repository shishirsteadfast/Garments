<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">All Purchase Orders</h1>
    <a href="{{ route('po.create') }}" class="bg-green-600 text-white px-6 py-3 rounded mb-6 inline-block">+ Create New PO</a>

    <table class="w-full border">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="p-4">PO Number</th>
                <th class="p-4">Buyer</th>
                <th class="p-4">Style</th>
                <th class="p-4">Total Qty</th>
                <th class="p-4">Amount</th>
                <th class="p-4">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pos as $po)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-4 text-center">{{ $po->po_number }}</td>
                <td class="p-4">{{ $po->buyer?->name }}</td>
                <td class="p-4">{{ $po->style_no }}</td>
                <td class="p-4 text-center">{{ number_format($po->total_pcs) }}</td>
                <td class="p-4 text-right">${{ number_format($po->total_amount, 2) }}</td>
                <td class="p-4 text-center">
                    <a href="{{ route('po.show', $po->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-6">{{ $pos->links() }}</div>
</div>