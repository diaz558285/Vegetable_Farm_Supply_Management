<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Vegetables</h2>
            @if(auth()->user()->role === 'owner')
                <a href="{{ route('vegetables.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Add Vegetable</a>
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Current Stock</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vegetables as $vegetable)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">{{ $vegetable->vegetable_code }}</td>
                                    <td class="px-6 py-4">{{ $vegetable->vegetable_name }}</td>
                                    <td class="px-6 py-4">{{ $vegetable->unit }}</td>
                                    <td class="px-6 py-4">
                                        <strong>{{ $vegetable->inventory?->current_stock ?? 0 }}</strong>
                                    </td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('vegetables.show', $vegetable) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                                        @if(auth()->user()->role === 'owner')
                                            <a href="{{ route('vegetables.edit', $vegetable) }}" class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</a>
                                            <form action="{{ route('vegetables.destroy', $vegetable) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No vegetables found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $vegetables->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>