<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Price Histories</h2>
            @if(auth()->user()->role === 'owner')
                <a href="{{ route('price-histories.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Record Price</a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vegetable</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Effective Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($priceHistories as $priceHistory)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">{{ $priceHistory->vegetable->vegetable_name }}</td>
                                    <td class="px-6 py-4 font-semibold text-gray-700">{{ $priceHistory->vegetable->unit }}</td>
                                    <td class="px-6 py-4 font-bold text-blue-600">₱{{ number_format($priceHistory->price_per_unit, 2) }}</td>
                                    <td class="px-6 py-4">{{ $priceHistory->effective_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">{{ $priceHistory->user->full_name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('price-histories.show', $priceHistory) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                                        @if(auth()->user()->role === 'owner')
                                            <a href="{{ route('price-histories.edit', $priceHistory) }}" class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</a>
                                            <form action="{{ route('price-histories.destroy', $priceHistory) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No price records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $priceHistories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>