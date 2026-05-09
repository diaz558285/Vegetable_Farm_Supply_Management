<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">{{ $inventory->vegetable->vegetable_name }} - Inventory</h2>
            <div class="space-x-2">
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('inventories.edit', $inventory) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
                @endif
                <a href="{{ route('inventories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Inventory Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Inventory Information</h3>
                    <dl class="space-y-4">
                        <div>
                            <dt class="font-semibold text-gray-700">Vegetable:</dt>
                            <dd class="text-gray-900">{{ $inventory->vegetable->vegetable_name }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-gray-700">Code:</dt>
                            <dd class="text-gray-900">{{ $inventory->vegetable->vegetable_code }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-gray-700">Unit:</dt>
                            <dd class="text-gray-900">{{ $inventory->vegetable->unit }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Stock Information</h3>
                    <dl class="space-y-4">
                        <div>
                            <dt class="font-semibold text-gray-700">Current Stock:</dt>
                            <dd class="text-4xl font-bold text-blue-600">{{ $inventory->current_stock }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-gray-700">Status:</dt>
                            <dd>
                                @if($inventory->isLowStock())
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">⚠️ Low Stock (< 10)</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">✓ Adequate Stock</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('stock-ins.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Record Stock In</a>
                    <a href="{{ route('stock-outs.create') }}" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">Record Stock Out</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>