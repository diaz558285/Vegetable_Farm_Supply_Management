<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Stock In</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('stock-ins.update', $stockIn) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Vegetable</label>
                            <select name="vegetable_id" class="w-full px-4 py-2 border rounded @error('vegetable_id') border-red-500 @enderror" required>
                                @foreach($vegetables as $vegetable)
                                    <option value="{{ $vegetable->id }}" @selected($stockIn->vegetable_id === $vegetable->id)>{{ $vegetable->vegetable_name }}</option>
                                @endforeach
                            </select>
                            @error('vegetable_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Harvest Batch</label>
                            <select name="batch_id" class="w-full px-4 py-2 border rounded @error('batch_id') border-red-500 @enderror" required>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch->id }}" @selected($stockIn->batch_id === $batch->id)>{{ $batch->batch_code }} - {{ $batch->vegetable->vegetable_name }}</option>
                                @endforeach
                            </select>
                            @error('batch_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Quantity</label>
                            <input type="number" name="quantity" step="0.01" value="{{ $stockIn->quantity }}" class="w-full px-4 py-2 border rounded @error('quantity') border-red-500 @enderror" required>
                            @error('quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Date Recorded</label>
                            <input type="date" name="date_recorded" value="{{ $stockIn->date_recorded->format('Y-m-d') }}" class="w-full px-4 py-2 border rounded @error('date_recorded') border-red-500 @enderror" required>
                            @error('date_recorded')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Update</button>
                            <a href="{{ route('stock-ins.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>