<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">{{ $vegetable->vegetable_name }}</h2>
            <div class="space-x-2">
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('vegetables.edit', $vegetable) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
                @endif
                <a href="{{ route('vegetables.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Vegetable Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Details</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="font-semibold text-gray-700">Code:</dt>
                            <dd class="text-gray-900">{{ $vegetable->vegetable_code }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-gray-700">Name:</dt>
                            <dd class="text-gray-900">{{ $vegetable->vegetable_name }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-gray-700">Unit:</dt>
                            <dd class="text-gray-900">{{ $vegetable->unit }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-gray-700">Description:</dt>
                            <dd class="text-gray-900">{{ $vegetable->description ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Inventory Status</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="font-semibold text-gray-700">Current Stock:</dt>
                            <dd class="text-2xl font-bold text-green-600">{{ $vegetable->inventory?->current_stock ?? 0 }} {{ $vegetable->unit }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-gray-700">Status:</dt>
                            <dd>
                                @if($vegetable->inventory?->isLowStock())
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">⚠️ Low Stock</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">✓ Adequate Stock</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-gray-700">Current Price:</dt>
                            <dd class="text-xl font-bold text-blue-600">
                                @if($vegetable->currentPrice())
                                    ₱{{ number_format($vegetable->currentPrice()->price_per_unit, 2) }}
                                @else
                                    N/A
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Stock In History -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Stock In History</h3>
                    @if($vegetable->stockIns->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batch Code</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($vegetable->stockIns as $stockIn)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-6 py-4">{{ $stockIn->quantity }} {{ $vegetable->unit }}</td>
                                            <td class="px-6 py-4">{{ $stockIn->batch->batch_code ?? 'N/A' }}</td>
                                            <td class="px-6 py-4">{{ $stockIn->date_recorded->format('M d, Y') }}</td>
                                            <td class="px-6 py-4">{{ $stockIn->user->full_name ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">No stock in records found.</p>
                    @endif
                </div>
            </div>

            <!-- Stock Out History -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Stock Out History</h3>
                    @if($vegetable->stockOuts->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delivery Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delivered By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($vegetable->stockOuts as $stockOut)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-6 py-4">{{ $stockOut->quantity }} {{ $vegetable->unit }}</td>
                                            <td class="px-6 py-4">{{ $stockOut->customer->customer_name ?? 'N/A' }}</td>
                                            <td class="px-6 py-4">{{ $stockOut->delivery_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4">{{ $stockOut->user->full_name ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">No stock out records found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>