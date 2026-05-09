<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Price Record</h2>
            <div class="space-x-2">
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('price-histories.edit', $priceHistory) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
                @endif
                <a href="{{ route('price-histories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Price Details</h3>
                <dl class="grid grid-cols-2 gap-6">
                    <div>
                        <dt class="font-semibold text-gray-700 mb-2">Vegetable:</dt>
                        <dd class="text-gray-900 text-lg">{{ $priceHistory->vegetable->vegetable_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700 mb-2">Unit:</dt>
                        <dd class="text-gray-900 text-lg font-semibold">{{ $priceHistory->vegetable->unit }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700 mb-2">Price Per Unit:</dt>
                        <dd class="text-3xl font-bold text-blue-600">₱{{ number_format($priceHistory->price_per_unit, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700 mb-2">Price for 10 units:</dt>
                        <dd class="text-2xl font-semibold text-green-600">
                            ₱{{ number_format($priceHistory->price_per_unit * 10, 2) }}
                        </dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="font-semibold text-gray-700 mb-2">Effective Date:</dt>
                        <dd class="text-gray-900 text-lg">{{ $priceHistory->effective_date->format('F d, Y') }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="font-semibold text-gray-700 mb-2">Recorded By:</dt>
                        <dd class="text-gray-900 text-lg">{{ $priceHistory->user->full_name ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Price History for this Vegetable -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mt-6">
                <h3 class="text-lg font-semibold mb-4">All Prices for {{ $priceHistory->vegetable->vegetable_name }}</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Effective Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($priceHistory->vegetable->priceHistories()->orderBy('effective_date', 'desc')->get() as $history)
                                <tr class="border-t hover:bg-gray-50 @if($history->id === $priceHistory->id) bg-blue-50 @endif">
                                    <td class="px-6 py-4 font-semibold">₱{{ number_format($history->price_per_unit, 2) }}/{{ $priceHistory->vegetable->unit }}</td>
                                    <td class="px-6 py-4">{{ $history->effective_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">{{ $history->user->full_name ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>