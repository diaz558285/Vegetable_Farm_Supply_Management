<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Stock In Records</h2>
            <a href="{{ route('stock-ins.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Record Stock In</a>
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batch</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockIns as $stockIn)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">{{ $stockIn->vegetable->vegetable_name }}</td>
                                    <td class="px-6 py-4">{{ $stockIn->batch->batch_code }}</td>
                                    <td class="px-6 py-4">{{ $stockIn->quantity }} {{ $stockIn->vegetable->unit }}</td>
                                    <td class="px-6 py-4">{{ $stockIn->date_recorded->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">{{ $stockIn->user->full_name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('stock-ins.show', $stockIn) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                                        
                                        @if(auth()->user()->role === 'owner')
                                            <a href="{{ route('stock-ins.edit', $stockIn) }}" class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</a>
                                            <form action="{{ route('stock-ins.destroy', $stockIn) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No stock in records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $stockIns->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>