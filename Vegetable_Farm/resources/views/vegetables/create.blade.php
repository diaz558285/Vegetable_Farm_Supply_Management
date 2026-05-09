<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Add Vegetable</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('vegetables.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Vegetable Code</label>
                            <input type="text" name="vegetable_code" value="{{ old('vegetable_code') }}" class="w-full px-4 py-2 border rounded @error('vegetable_code') border-red-500 @enderror" placeholder="e.g., V1" required>
                            @error('vegetable_code')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Vegetable Name</label>
                            <input type="text" name="vegetable_name" value="{{ old('vegetable_name') }}" class="w-full px-4 py-2 border rounded @error('vegetable_name') border-red-500 @enderror" placeholder="e.g., Eggplant" required>
                            @error('vegetable_name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Unit</label>
                            <select name="unit" class="w-full px-4 py-2 border rounded" required>
                                <option value="">Select Unit</option>
                                <option value="kg">Kilogram (kg)</option>
                                <option value="bundle">Bundle</option>
                                <option value="pcs">Pieces (pcs)</option>
                            </select>
                            @error('unit')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Description (Optional)</label>
                            <textarea name="description" class="w-full px-4 py-2 border rounded" rows="3" placeholder="Add description here...">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Save</button>
                            <a href="{{ route('vegetables.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>