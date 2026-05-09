<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Record Stock Out</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('stock-outs.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Customer</label>
                            <select name="customer_id" class="w-full px-4 py-2 border rounded @error('customer_id') border-red-500 @enderror" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->customer_name }}</option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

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
                            <label class="block text-gray-700 font-bold mb-2">Quantity</label>
                            <input type="number" name="quantity" step="0.01" value="{{ old('quantity') }}" class="w-full px-4 py-2 border rounded @error('quantity') border-red-500 @enderror" placeholder="0.00" required>
                            @error('quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Delivery Date</label>
                            <input type="date" name="delivery_date" value="{{ old('delivery_date', now()->toDateString()) }}" class="w-full px-4 py-2 border rounded @error('delivery_date') border-red-500 @enderror" required>
                            @error('delivery_date')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                            <p class="text-gray-500 text-sm mt-1">Choose the date when vegetables will be delivered</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Status</label>
                                <select name="status" class="w-full px-4 py-2 border rounded @error('status') border-red-500 @enderror" required>
                                <option value="pending" selected>Pending</option>
                                <option value="for_delivery">For Delivery</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                                </select>

                            @error('status')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror   
                            </div>

                        <div class="flex space-x-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Save</button>
                            <a href="{{ route('stock-outs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>