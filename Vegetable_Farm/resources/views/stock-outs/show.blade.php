<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Stock Out Record</h2>
            <div class="space-x-2">
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('stock-outs.edit', $stockOut) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
                @endif
                <a href="{{ route('stock-outs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Stock Out Details</h3>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="font-semibold text-gray-700">Vegetable:</dt>
                        <dd class="text-gray-900">{{ $stockOut->vegetable->vegetable_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Customer:</dt>
                        <dd class="text-gray-900">{{ $stockOut->customer->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Quantity:</dt>
                        <dd class="text-gray-900">{{ $stockOut->quantity }} {{ $stockOut->vegetable->unit }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Delivery Date:</dt>
                        <dd class="text-gray-900">{{ $stockOut->delivery_date->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Recorded By:</dt>
                        <dd class="text-gray-900">{{ $stockOut->user->full_name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Customer Type:</dt>
                        <dd class="text-gray-900">{{ $stockOut->customer->customer_type }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Status:</dt>
                            <dd>
                                <span class="px-2 py-1 text-xs rounded 
                                    @if($stockOut->status === 'delivered') bg-green-200 text-green-800
                                    @elseif($stockOut->status === 'pending') bg-yellow-200 text-yellow-800
                                    @elseif($stockOut->status === 'for_delivery') bg-blue-200 text-blue-800
                                    @else bg-red-200 text-red-800 @endif">

                                {{ ucfirst(str_replace('_', ' ', $stockOut->status ?? 'pending')) }}
                                </span>
                            </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>