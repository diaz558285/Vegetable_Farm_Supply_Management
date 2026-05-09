<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Add Customer</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('customers.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Customer Code</label>
                            <input type="text" name="customer_code" value="{{ old('customer_code') }}" class="w-full px-4 py-2 border rounded @error('customer_code') border-red-500 @enderror" placeholder="e.g., C1" required>
                            @error('customer_code')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Customer Name</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="w-full px-4 py-2 border rounded @error('customer_name') border-red-500 @enderror" placeholder="e.g., ABC Store" required>
                            @error('customer_name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Customer Type</label>
                            <select name="customer_type" class="w-full px-4 py-2 border rounded" required>
                                <option value="">Select Type</option>
                                <option value="Store">Store</option>
                                <option value="Individual">Individual</option>
                            </select>
                            @error('customer_type')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Address</label>
                            <textarea name="address" class="w-full px-4 py-2 border rounded" rows="3" placeholder="Enter complete address" required>{{ old('address') }}</textarea>
                            @error('address')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Contact Number</label>
                            <input type="text" name="contact_number" value="{{ old('contact_number') }}" class="w-full px-4 py-2 border rounded @error('contact_number') border-red-500 @enderror" placeholder="e.g., 09123456789" required>
                            @error('contact_number')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Save</button>
                            <a href="{{ route('customers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>