<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Inventory</h2>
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Current Stock</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inventories as $inventory)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">{{ $inventory->vegetable->vegetable_name }}</td>
                                    <td class="px-6 py-4">{{ $inventory->vegetable->unit }}</td>
                                    <td class="px-6 py-4 font-semibold text-lg">{{ $inventory->current_stock }}</td>
                                    <td class="px-6 py-4">
                                        @if($inventory->isLowStock())
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">⚠️ Low Stock</span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">✓ In Stock</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('inventories.show', $inventory) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                                        @if(auth()->user()->role === 'owner')
                                            <a href="{{ route('inventories.edit', $inventory) }}" class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</a>
                                            <form action="{{ route('inventories.destroy', $inventory) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No inventory records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $inventories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>