<x-app-layout>
    <x-slot name="header">
       <div class="flex items-center justify-between h-13">

        <div class="flex items-center gap-3">
            <img src="{{ asset('images/vegetable.jpg') }}"
                 alt="Logo"
                 class="h-10 w-10 rounded-full object-cover">

            <h2 class="font-semibold text-xl text-gray-800">
                Vegetable Farm Supply System
            </h2>
        </div>

    </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
             <h2 class="font-semibold text-xl text-gray-800 mb-4">
            Dashboard Overview
            </h2>
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Total Vegetables</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalVegetables }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Total Customers</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalCustomers }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Stock In Records</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalStockIns }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Stock Out Records</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalStockOuts }}</div>
                </div>
            </div>

            <!-- Low Stock Alert -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">⚠️ Low Stock Items (less than 10 units)</h3>
                    @if($lowStockItems->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vegetable</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Current Stock</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lowStockItems as $item)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-6 py-4 font-semibold">{{ $item->vegetable->vegetable_name }}</td>
                                            <td class="px-6 py-4 font-semibold text-red-600">{{ $item->current_stock }} {{ $item->vegetable->unit }}</td>
                                            <td class="px-6 py-4">
                                                <a href="{{ route('stock-ins.create') }}" class="text-blue-600 hover:text-blue-900 text-sm">Add Stock</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">✓ All items have sufficient stock.</p>
                    @endif
                </div>
            </div>

            <!-- Recent Stock In Transactions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Recent Stock In Transactions</h3>
                    @if($recentTransactions->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vegetable</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batch</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTransactions as $trans)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-6 py-4">{{ $trans->vegetable->vegetable_name }}</td>
                                            <td class="px-6 py-4">{{ $trans->quantity }} {{ $trans->vegetable->unit }}</td>
                                            <td class="px-6 py-4">{{ $trans->batch->batch_code }}</td>
                                            <td class="px-6 py-4">{{ $trans->date_recorded->format('M d, Y') }}</td>
                                            <td class="px-6 py-4">{{ $trans->user->full_name }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

                <div class="bg-yellow-100 p-6 rounded shadow-sm">
                    <div class="text-sm text-gray-600">Pending</div>
                    <div class="text-2xl font-bold">{{ $pendingStockOuts }}</div>
                </div>

                <div class="bg-blue-100 p-6 rounded shadow-sm">
                    <div class="text-sm text-gray-600">For Delivery</div>
                    <div class="text-2xl font-bold">{{ $forDeliveryStockOuts }}</div>
                </div>

                <div class="bg-green-100 p-6 rounded shadow-sm">
                     <div class="text-sm text-gray-600">Delivered</div>
                    <div class="text-2xl font-bold">{{ $deliveredStockOuts }}</div>
                </div>
    
                <div class="bg-red-100 p-6 rounded shadow-sm">
                    <div class="text-sm text-gray-600">Cancelled</div>
                    <div class="text-2xl font-bold">{{ $cancelledStockOuts }}</div>
                </div>

            </div>


            <!-- Recent Stock Out Transactions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Recent Deliveries</h3>
                    @if($recentDeliveries->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vegetable</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentDeliveries as $delivery)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-6 py-4">{{ $delivery->vegetable->vegetable_name }}</td>
                                            <td class="px-6 py-4">{{ $delivery->quantity }} {{ $delivery->vegetable->unit }}</td>
                                            <td class="px-6 py-4">{{ $delivery->customer->customer_name }}</td>
                                            <td class="px-6 py-4">{{ $delivery->delivery_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4">{{ $delivery->user->full_name ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Price Changes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Recent Price Changes</h3>
                    @if($recentPrices->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vegetable</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Effective Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Updated By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPrices as $price)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-6 py-4">{{ $price->vegetable->vegetable_name }}</td>
                                            <td class="px-6 py-4">{{ $price->vegetable->unit }}</td>
                                            <td class="px-6 py-4 font-semibold text-blue-600">₱{{ number_format($price->price_per_unit, 2) }}</td>
                                            <td class="px-6 py-4">{{ $price->effective_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4">{{ $price->user->full_name ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">No price records found.</p>
                    @endif
                </div>
            </div>

        
        </div>
    </div>
</x-app-layout>