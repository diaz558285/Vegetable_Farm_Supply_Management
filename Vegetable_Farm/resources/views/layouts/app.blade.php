<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

  <body class="font-sans antialiased">
<div class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside class="w-64 bg-green-700 text-white shadow-lg">
        <div class="p-6 text-2xl font-bold border-b border-green-600">
            <div class="text-sm mb-3">
            👤 {{ auth()->user()->full_name }}
            </div>
        </div>

        <nav class="mt-6 space-y-2 px-4">

            {{-- Dashboard --}}
            @if(auth()->user()->role == 'owner')
                <a href="{{ route('owner.dashboard') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                    🏠 Dashboard
                </a>
            @else
                <a href="{{ route('assistant.dashboard') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                    🏠 Dashboard
                </a>
            @endif


            {{-- OWNER ONLY --}}
            @if(auth()->user()->role == 'owner')

                <a href="{{ route('vegetables.index') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                    🥬 Vegetables
                </a>

                <a href="{{ route('customers.index') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                    👥 Customers
                </a>

                <a href="{{ route('harvest-batches.index') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                    🌾 Harvest Batches
                </a>

                <a href="{{ route('price-histories.index') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                    💰 Prices
                </a>

                <a href="{{ route('users.index') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                    👨‍💼 Users
                </a>

            @endif


            {{-- BOTH OWNER + ASSISTANT --}}
            <a href="{{ route('stock-ins.index') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                📥 Stock In
            </a>

            <a href="{{ route('stock-outs.index') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                🚚 Stock Out
            </a>

            <a href="{{ route('inventories.index') }}" class="block px-4 py-2 rounded hover:bg-green-600">
                📊 Inventory
            </a>

            <a href="{{ route('profile.edit') }}"
            class="block px-4 py-2 rounded hover:bg-green-600 mb-2">
            ⚙️ Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
            @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-2 rounded hover:bg-red-600">
                    🚪 Logout
                </button>
            </form>

        </nav>
    </aside>


    <!-- Main Content -->
    <div class="flex-1">

        @isset($header)
            <header class="bg-white shadow p-4">
                {{ $header }}
            </header>
        @endisset

        <main class="p-6">
            {{ $slot }}
        </main>

    </div>

</div>
</body>
</html>
