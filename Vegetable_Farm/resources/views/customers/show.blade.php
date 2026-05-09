<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">{{ $customer->customer_name }}</h2>
            <div class="space-x-2">
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('customers.edit', $customer) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
                @endif
                <a href="{{ route('customers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Customer Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Customer Information</h3>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="font-semibold text-gray-700">Code:</dt>
                        <dd class="text-gray-900">{{ $customer->customer_code }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Name:</dt>
                        <dd class="text-gray-900">{{ $customer->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Type:</dt>
                        <dd class="text-gray-900">{{ $customer->customer_type }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Contact:</dt>
                        <dd class="text-gray-900">{{ $customer->contact_number }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="font-semibold text-gray-700">Address:</dt>
                        <dd class="text-gray-900">{{ $customer->address }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Delivery History -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Delivery History</h3>
                    @if($customer->stockOuts->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vegetable</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delivery Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delivered By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customer->stockOuts as $delivery)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-6 py-4">{{ $delivery->vegetable->vegetable_name }}</td>
                                            <td class="px-6 py-4">{{ $delivery->quantity }} {{ $delivery->vegetable->unit }}</td>
                                            <td class="px-6 py-4">{{ $delivery->delivery_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4">{{ $delivery->user->full_name ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">No delivery records found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>