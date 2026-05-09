<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Harvest Batches</h2>
            @if(auth()->user()->role === 'owner')
                <a href="{{ route('harvest-batches.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Add Batch</a>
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vegetable</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harvest Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quality</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($batches as $batch)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">{{ $batch->batch_code }}</td>
                                    <td class="px-6 py-4">{{ $batch->vegetable->vegetable_name }}</td>
                                    <td class="px-6 py-4">{{ $batch->harvest_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded text-xs font-semibold
                                            @if($batch->quality_status === 'excellent') bg-green-100 text-green-800
                                            @elseif($batch->quality_status === 'good') bg-blue-100 text-blue-800
                                            @elseif($batch->quality_status === 'fair') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($batch->quality_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('harvest-batches.show', $batch) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                                        @if(auth()->user()->role === 'owner')
                                            <a href="{{ route('harvest-batches.edit', $batch) }}" class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</a>
                                            <form action="{{ route('harvest-batches.destroy', $batch) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No harvest batches found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $batches->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>