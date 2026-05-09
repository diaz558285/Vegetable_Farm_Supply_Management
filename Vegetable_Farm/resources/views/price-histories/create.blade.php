<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Record Price</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('price-histories.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Vegetable</label>
                            <select name="vegetable_id" class="w-full px-4 py-2 border rounded @error('vegetable_id') border-red-500 @enderror" required>
                                <option value="">Select Vegetable</option>
                                @foreach($vegetables as $vegetable)
                                    <option value="{{ $vegetable->id }}">{{ $vegetable->vegetable_name }}</option>
                                @endforeach
                            </select>
                            @error('vegetable_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Price Per Unit (₱)</label>
                            <input type="number" name="price_per_unit" step="0.01" value="{{ old('price_per_unit') }}" class="w-full px-4 py-2 border rounded @error('price_per_unit') border-red-500 @enderror" placeholder="0.00" required>
                            @error('price_per_unit')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Effective Date</label>
                            <input type="date" name="effective_date" value="{{ old('effective_date') }}" class="w-full px-4 py-2 border rounded @error('effective_date') border-red-500 @enderror" required>
                            @error('effective_date')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Save</button>
                            <a href="{{ route('price-histories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>