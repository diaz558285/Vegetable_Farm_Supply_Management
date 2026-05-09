<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Stock Out</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('stock-outs.update', $stockOut) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Customer</label>
                            <select name="customer_id" class="w-full px-4 py-2 border rounded @error('customer_id') border-red-500 @enderror" required>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected($stockOut->customer_id === $customer->id)>{{ $customer->customer_name }}</option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Vegetable</label>
                            <select name="vegetable_id" class="w-full px-4 py-2 border rounded @error('vegetable_id') border-red-500 @enderror" required>
                                @foreach($vegetables as $vegetable)
                                    <option value="{{ $vegetable->id }}" @selected($stockOut->vegetable_id === $vegetable->id)>{{ $vegetable->vegetable_name }}</option>
                                @endforeach
                            </select>
                            @error('vegetable_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Quantity</label>
                            <input type="number" name="quantity" step="0.01" value="{{ $stockOut->quantity }}" class="w-full px-4 py-2 border rounded @error('quantity') border-red-500 @enderror" required>
                            @error('quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Delivery Date</label>
                            <input type="date" name="delivery_date" value="{{ $stockOut->delivery_date->format('Y-m-d') }}" class="w-full px-4 py-2 border rounded @error('delivery_date') border-red-500 @enderror" required>
                            @error('delivery_date')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Status</label>

                                <select name="status" class="w-full px-4 py-2 border rounded @error('status') border-red-500 @enderror" required>
                                    <option value="pending" @selected($stockOut->status === 'pending')>Pending</option>
                                    <option value="for_delivery" @selected($stockOut->status === 'for_delivery')>For Delivery</option>
                                    <option value="delivered" @selected($stockOut->status === 'delivered')>Delivered</option>
                                    <option value="cancelled" @selected($stockOut->status === 'cancelled')>Cancelled</option>
                                </select>

                                @error('status')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Update</button>
                            <a href="{{ route('stock-outs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>