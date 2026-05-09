<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Stock Out Records</h2>
            <a href="{{ route('stock-outs.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Record Stock Out</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif
            
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vegetable</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delivery Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockOuts as $stockOut)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">{{ $stockOut->vegetable->vegetable_name }}</td>
                                    <td class="px-6 py-4">{{ $stockOut->customer->customer_name }}</td>
                                    <td class="px-6 py-4">{{ $stockOut->quantity }} {{ $stockOut->vegetable->unit }}</td>
                                    <td class="px-6 py-4">{{ $stockOut->delivery_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded 
                                        @if($stockOut->status === 'delivered') bg-green-200 text-green-800
                                        @elseif($stockOut->status === 'pending') bg-yellow-200 text-yellow-800
                                        @elseif($stockOut->status === 'for_delivery') bg-blue-200 text-blue-800
                                        @else bg-red-200 text-red-800 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $stockOut->status ?? 'pending')) }}
                                    </span>
                                    </td>

                                    <td class="px-6 py-4">{{ $stockOut->user->full_name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('stock-outs.show', $stockOut) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                                        
                                        @if(auth()->user()->role === 'owner')
                                            <a href="{{ route('stock-outs.edit', $stockOut) }}" class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</a>
                                            <form action="{{ route('stock-outs.destroy', $stockOut) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">No stock out records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $stockOuts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>