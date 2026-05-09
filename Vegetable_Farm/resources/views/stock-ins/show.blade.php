<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Stock In Record</h2>
            <div class="space-x-2">
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('stock-ins.edit', $stockIn) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
                @endif
                <a href="{{ route('stock-ins.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Stock In Details</h3>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="font-semibold text-gray-700">Vegetable:</dt>
                        <dd class="text-gray-900">{{ $stockIn->vegetable->vegetable_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Batch Code:</dt>
                        <dd class="text-gray-900">{{ $stockIn->batch->batch_code }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Quantity:</dt>
                        <dd class="text-gray-900">{{ $stockIn->quantity }} {{ $stockIn->vegetable->unit }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Date Recorded:</dt>
                        <dd class="text-gray-900">{{ $stockIn->date_recorded->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Recorded By:</dt>
                        <dd class="text-gray-900">{{ $stockIn->user->full_name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Quality Status:</dt>
                        <dd>
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($stockIn->batch->quality_status === 'excellent') bg-green-100 text-green-800
                                @elseif($stockIn->batch->quality_status === 'good') bg-blue-100 text-blue-800
                                @elseif($stockIn->batch->quality_status === 'fair') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($stockIn->batch->quality_status) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>