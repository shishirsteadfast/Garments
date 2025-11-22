<div class="max-w-7xl mx-auto p-8 bg-gray-50 rounded-2xl shadow-2xl">

    <h1 class="text-5xl font-bold text-center mb-10 text-indigo-900">Create Purchase Order</h1>

    <!-- Multiple Select Size -->
    <div class="bg-white p-8 rounded-2xl shadow-xl mb-10 border-4 border-indigo-200">
        <label class="flex items-center space-x-5 cursor-pointer mb-6">
            <input type="checkbox" wire:model.live="use_custom_sizes" class="w-10 h-10 text-indigo-600 rounded">
            <span class="text-3xl font-bold text-indigo-900">
                Use Custom Sizes (Multiple Select)
            </span>
        </label>

        @if($use_custom_sizes)
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <select wire:model.live="selected_sizes" multiple class="w-full h-96 p-6 border-4 border-indigo-600 rounded-2xl text-xl font-medium bg-white shadow-inner">
                        @foreach($available_sizes as $size)
                            <option value="{{ $size }}" class="py-4 px-6 hover:bg-indigo-100 text-lg">{{ $size }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 p-8 rounded-2xl">
                    <h3 class="text-2xl font-bold text-indigo-900 mb-6">Selected Sizes ({{ count($selected_sizes) }})</h3>
                    <div class="grid grid-cols-4 gap-4">
                        @foreach($selected_sizes as $size)
                            <span class="bg-indigo-700 text-white px-6 py-4 rounded-full text-center font-bold text-xl shadow-lg">
                                {{ $size }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="p-8 bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl">
                <p class="text-3xl font-bold text-green-800 text-center">
                    Default Sizes: <span class="text-4xl">S | M | L | XL | XXL</span>
                </p>
            </div>
        @endif
    </div>

    <form wire:submit.prevent="save" class="space-y-10">

        <!-- Header Fields -->
        <div class="grid grid-cols-3 gap-8 bg-white p-8 rounded-2xl shadow">
            <div><label class="font-bold text-xl">Buyer</label>
                <select wire:model="buyer_id" class="w-full border-2 p-4 rounded-xl text-lg" required>
                    <option value="">Select Buyer</option>
                    @foreach($buyers as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
                </select>
            </div>
            <div><label class="font-bold text-xl">Vendor</label>
                <select wire:model="vendor_id" class="w-full border-2 p-4 rounded-xl text-lg" required>
                    <option value="">Select Vendor</option>
                    @foreach($vendors as $v)<option value="{{ $v->id }}">{{ $v->name }}</option>@endforeach
                </select>
            </div>
            <div><label class="font-bold text-xl">Style No</label><input type="text" wire:model="style_no" class="w-full border-2 p-4 rounded-xl text-lg" required></div>
        </div>

        @php $sizes = $use_custom_sizes ? $selected_sizes : ['S','M','L','XL','XXL']; @endphp

        <!-- Breakdown Table -->
        <div class="overflow-x-auto">
            <table class="w-full border-4 border-black">
                <thead class="bg-gray-800 text-white text-xl">
                    <tr>
                        <th class="border border-black p-4">Color</th>
                        <th class="border border-black p-4">Price/PC</th>
                        @foreach($sizes as $s)
                            <th class="border border-black p-4 font-bold">{{ $s }}</th>
                        @endforeach
                        <th class="border border-black p-4">Total</th>
                        <th class="border border-black p-4">AOP Design</th>
                        <th class="border border-black p-4">
                            <button type="button" wire:click="addColorRow" class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-full text-2xl font-bold">+</button>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($breakdowns as $i => $row)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-black p-3"><input type="text" wire:model="breakdowns.{{ $i }}.color_aop" class="w-full text-lg"></td>
                        <td class="border border-black p-3 text-center"><input type="number" step="0.01" wire:model="breakdowns.{{ $i }}.price_per_pc" class="w-24 text-lg"></td>
                        @foreach($sizes as $s)
                            <td class="border border-black p-3 text-center"><input type="number" wire:model="breakdowns.{{ $i }}.size_quantities.{{ $s }}" class="w-24 text-lg font-bold"></td>
                        @endforeach
                        <td class="border border-black p-3 font-bold text-center text-2xl text-blue-800">{{ $row['total_per_color'] ?? 0 }}</td>
                        <td class="border border-black p-3">
                            <input type="file" wire:model="breakdowns.{{ $i }}.images" multiple class="text-sm">
                            <div class="grid grid-cols-3 gap-2 mt-2">
                                @foreach($row['images'] ?? [] as $img)
                                    <img src="{{ $img->temporaryUrl() }}" class="w-28 h-28 object-cover border-2 rounded">
                                @endforeach
                            </div>
                        </td>
                        <td class="border border-black p-3 text-center">
                            <button type="button" wire:click="removeColorRow({{ $i }})" class="text-red-600 text-4xl font-bold">×</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Summary Box -->
        <div class="text-right my-10">
            <div class="inline-block bg-gray-100 border-4 border-black p-8 rounded-2xl shadow-2xl text-2xl font-bold">
                <div>Total Qty/PC: <span class="text-blue-800">{{ number_format($total_pcs) }}</span></div>
                <div>Total Qty/DZ: <span class="text-blue-800">{{ number_format($total_pcs/12, 2) }}</span></div>
                <div>Price/PC: <span class="text-green-700">${{ $total_pcs > 0 ? number_format($total_amount / $total_pcs, 3) : '0.000' }}</span></div>
                <div class="text-3xl text-red-700">Total Cost: ${{ number_format($total_amount, 2) }}</div>
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="bg-gradient-to-r from-indigo-700 to-purple-800 hover:from-indigo-800 hover:to-purple-900 text-white font-bold text-4xl px-24 py-8 rounded-2xl shadow-2xl">
                Create PO & Generate PDF
            </button>
        </div>
    </form>
</div>