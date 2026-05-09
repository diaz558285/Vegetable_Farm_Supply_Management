<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Harvest Batch</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('harvest-batches.update', $harvestBatch) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Vegetable</label>
                            <select name="vegetable_id" class="w-full px-4 py-2 border rounded @error('vegetable_id') border-red-500 @enderror" required>
                                @foreach($vegetables as $vegetable)
                                    <option value="{{ $vegetable->id }}" @selected($harvestBatch->vegetable_id === $vegetable->id)>{{ $vegetable->vegetable_name }}</option>
                                @endforeach
                            </select>
                            @error('vegetable_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Batch Code</label>
                            <input type="text" name="batch_code" value="{{ $harvestBatch->batch_code }}" class="w-full px-4 py-2 border rounded @error('batch_code') border-red-500 @enderror" required>
                            @error('batch_code')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Harvest Date</label>
                            <input type="date" name="harvest_date" value="{{ $harvestBatch->harvest_date->format('Y-m-d') }}" class="w-full px-4 py-2 border rounded @error('harvest_date') border-red-500 @enderror" required>
                            @error('harvest_date')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Quality Status</label>
                            <select name="quality_status" class="w-full px-4 py-2 border rounded @error('quality_status') border-red-500 @enderror" required>
                                <option value="excellent" @selected($harvestBatch->quality_status === 'excellent')>Excellent</option>
                                <option value="good" @selected($harvestBatch->quality_status === 'good')>Good</option>
                                <option value="fair" @selected($harvestBatch->quality_status === 'fair')>Fair</option>
                                <option value="poor" @selected($harvestBatch->quality_status === 'poor')>Poor</option>
                            </select>
                            @error('quality_status')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Update</button>
                            <a href="{{ route('harvest-batches.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>