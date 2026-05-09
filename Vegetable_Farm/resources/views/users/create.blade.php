<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Create User</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf

                        <!-- First Name -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">First Name</label>
                            <input type="text" name="first_name"
                                   value="{{ old('first_name') }}"
                                   class="w-full px-4 py-2 border rounded"
                                   required>
                            @error('first_name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Last Name -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Last Name</label>
                            <input type="text" name="last_name"
                                   value="{{ old('last_name') }}"
                                   class="w-full px-4 py-2 border rounded"
                                   required>
                            @error('last_name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email')}}"
                                   autocomplete="off"
                                   class="w-full px-4 py-2 border rounded"
                                   required>
                            @error('email')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Password</label>
                            <input type="password" name="password"
                                    autocomplete="new-password"
                                   class="w-full px-4 py-2 border rounded"
                                   required>
                            @error('password')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Role -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Role</label>
                            <select name="role" class="w-full px-4 py-2 border rounded" required>
                                <option value="owner">Owner</option>
                                <option value="assistant">Assistant</option>
                            </select>
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                                Save
                            </button>

                            <a href="{{ route('users.index') }}"
                               class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>