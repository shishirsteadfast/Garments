<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-indigo-900 leading-tight">
            Dashboard - {{ auth()->user()->company->name ?? 'Garments ERP' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Top Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total POs -->
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 text-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-lg">Total Purchase Orders</p>
                            <p class="text-5xl font-bold mt-2">{{ $total_pos }}</p>
                            <p class="text-blue-200 mt-2">This Month: {{ $pos_this_month }}</p>
                        </div>
                        <div class="text-6xl opacity-30">PO</div>
                    </div>
                </div>

                <!-- Total Value -->
                <div class="bg-gradient-to-br from-green-600 to-green-800 text-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-lg">Total Export Value</p>
                            <p class="text-5xl font-bold mt-2">${{ number_format($total_value, 0) }}</p>
                            <p class="text-green-200 mt-2">This Year 2025</p>
                        </div>
                        <div class="text-6xl opacity-30">$</div>
                    </div>
                </div>

                <!-- Pending Shipments -->
                <div class="bg-gradient-to-br from-orange-600 to-red-700 text-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-100 text-lg">Pending Shipments</p>
                            <p class="text-5xl font-bold mt-2">{{ $pending_shipments }}</p>
                            <p class="text-orange-200 mt-2">Next 30 Days</p>
                        </div>
                        <div class="text-6xl opacity-30">Ship</div>
                    </div>
                </div>

                <!-- Total Factories -->
                <div class="bg-gradient-to-br from-purple-600 to-indigo-800 text-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-lg">Active Vendors</p>
                            <p class="text-5xl font-bold mt-2">{{ $total_vendors }}</p>
                            <p class="text-purple-200 mt-2">Working with us</p>
                        </div>
                        <div class="text-6xl opacity-30">Factory</div>
                    </div>
                </div>
            </div>

            <!-- Recent POs + Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Recent Purchase Orders -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-2xl overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-700 to-purple-800 text-white p-6">
                        <h3 class="text-2xl font-bold">Recent Purchase Orders</h3>
                    </div>
                    <div class="p-6">
                        @if($recent_pos->count())
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b-2 border-gray-300 text-left text-gray-700">
                                        <th class="pb-3">PO No</th>
                                        <th class="pb-3">Style</th>
                                        <th class="pb-3">Buyer</th>
                                        <th class="pb-3 text-right">Value</th>
                                        <th class="pb-3 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recent_pos as $po)
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="py-4 font-bold text-indigo-700">{{ $po->po_number }}</td>
                                        <td class="py-4">{{ Str::limit($po->style_no, 20) }}</td>
                                        <td class="py-4">{{ $po->buyer->name }}</td>
                                        <td class="py-4 text-right font-bold">${{ number_format($po->total_amount, 0) }}</td>
                                        <td class="py-4 text-center">
                                            <span class="px-4 py-2 rounded-full text-xs font-bold 
                                                @if($po->status == 'confirmed') bg-green-100 text-green-800
                                                @elseif($po->status == 'pending') bg-yellow-100 text-yellow-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($po->status ?? 'Pending') }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-center text-gray-500 py-10">No Purchase Orders yet</p>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gradient-to-br from-indigo-600 to-purple-700 text-white p-8 rounded-2xl shadow-2xl space-y-6">
                    <h3 class="text-3xl font-bold text-center mb-8">Quick Actions</h3>
                    
                    <a href="{{ route('po.create') }}" class="block bg-white text-indigo-700 hover:bg-indigo-50 p-6 rounded-xl text-center font-bold text-xl shadow-lg transform hover:scale-105 transition">
                        Create New PO
                    </a>
                    
                    {{-- <a href="{{ route('invoice.create') }}" class="block bg-white text-green-700 hover:bg-green-50 p-6 rounded-xl text-center font-bold text-xl shadow-lg transform hover:scale-105 transition">
                        Generate Invoice
                    </a>
                    
                    <a href="{{ route('vendors.index') }}" class="block bg-white text-purple-700 hover:bg-purple-50 p-6 rounded-xl text-center font-bold text-xl shadow-lg transform hover:scale-105 transition">
                        Manage Vendors
                    </a>
                    
                    <a href="{{ route('reports.index') }}" class="block bg-white text-orange-700 hover:bg-orange-50 p-6 rounded-xl text-center font-bold text-xl shadow-lg transform hover:scale-105 transition">
                        View Reports
                    </a> --}}
                </div>
            </div>

            <!-- Upcoming Shipments -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-orange-600 text-white p-6">
                    <h3 class="text-2xl font-bold">Upcoming Shipments (Next 15 Days)</h3>
                </div>
                <div class="p-6">
                    @if($upcoming_shipments->count())
                        <div class="space-y-4">
                            @foreach($upcoming_shipments as $po)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                                <div>
                                    <p class="font-bold text-lg">{{ $po->po_number }} - {{ $po->style_no }}</p>
                                    <p class="text-gray-600">Ship Date: {{ $po->shipment_date?->format('d M Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-red-600">{{ $po->total_pcs }} pcs</p>
                                    <p class="text-gray-600">${{ number_format($po->total_amount, 0) }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-gray-500 py-10">No upcoming shipments in next 15 days</p>
                    @endif
                </div>
            </div>

            <!-- Footer Note -->
            <div class="text-center text-gray-600 mt-12">
                <p class="text-lg">
                    <strong>BD Garments Pro ERP</strong> • Made in Bangladesh • 
                    <span class="text-indigo-700">Running {{ now()->format('d M Y, h:i A') }}</span>
                </p>
            </div>
        </div>
    </div>
</x-app-layout>