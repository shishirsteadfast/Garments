<div class="max-w-7xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-4xl font-bold">PO: {{ $po->po_number }}</h1>
        <div class="space-x-4">
            <a href="{{ route('po.pdf', $po->id) }}" target="_blank" class="bg-blue-600 text-white px-8 py-4 rounded text-xl font-bold">View PO PDF</a>
            @if(!$po->invoice)
                <button wire:click="generateInvoice" class="bg-red-600 text-white px-8 py-4 rounded text-xl font-bold">Generate Proforma Invoice</button>
            @else
                <a href="{{ route('invoice.pdf', $po->invoice->id) }}" target="_blank" class="bg-green-600 text-white px-8 py-4 rounded text-xl font-bold">View Invoice PDF</a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded mb-6 text-xl">{{ session('success') }}</div>
    @endif

    <iframe src="{{ route('po.pdf', $po->id) }}" class="w-full h-screen border-4 border-gray-300 rounded-lg" frameborder="0"></iframe>
</div>