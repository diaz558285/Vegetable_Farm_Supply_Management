<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">{{ $harvestBatch->batch_code }}</h2>
            <div class="space-x-2">
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('harvest-batches.edit', $harvestBatch) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
                @endif
                <a href="{{ route('harvest-batches.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Batch Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Batch Information</h3>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="font-semibold text-gray-700">Code:</dt>
                        <dd class="text-gray-900">{{ $harvestBatch->batch_code }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Vegetable:</dt>
                        <dd class="text-gray-900">{{ $harvestBatch->vegetable->vegetable_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Harvest Date:</dt>
                        <dd class="text-gray-900">{{ $harvestBatch->harvest_date->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">Quality Status:</dt>
                        <dd>
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($harvestBatch->quality_status === 'excellent') bg-green-100 text-green-800
                                @elseif($harvestBatch->quality_status === 'good') bg-blue-100 text-blue-800
                                @elseif($harvestBatch->quality_status === 'fair') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($harvestBatch->quality_status) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Stock Ins from this Batch -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Stock In Records</h3>
                    @if($harvestBatch->stockIns->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Recorded</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($harvestBatch->stockIns as $stockIn)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-6 py-4">{{ $stockIn->quantity }} {{ $harvestBatch->vegetable->unit }}</td>
                                            <td class="px-6 py-4">{{ $stockIn->date_recorded->format('M d, Y') }}</td>
                                            <td class="px-6 py-4">{{ $stockIn->user->full_name ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">No stock in records found for this batch.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>