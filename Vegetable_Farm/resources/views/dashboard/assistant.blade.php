<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ __('Assistant Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Today's Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Today's Stock In</div>
                    <div class="text-3xl font-bold text-green-600">{{ $todayStockIns }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Today's Stock Out</div>
                    <div class="text-3xl font-bold text-red-600">{{ $todayStockOuts }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Total Inventory</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalInventory }}</div>
                </div>
            </div>

            <!-- Recent Stock In Transactions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Recent Transactions</h3>
                    @if($recentTransactions->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vegetable</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTransactions as $trans)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-6 py-4">
                                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">Stock In</span>
                                            </td>
                                            <td class="px-6 py-4">{{ $trans->vegetable->vegetable_name }}</td>
                                            <td class="px-6 py-4">{{ $trans->quantity }} {{ $trans->vegetable->unit }}</td>
                                            <td class="px-6 py-4">{{ $trans->date_recorded->format('M d, Y') }}</td>
                                            <td class="px-6 py-4">{{ $trans->user->full_name }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">No recent transactions found.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>