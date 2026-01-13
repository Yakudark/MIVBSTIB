@php
    use Illuminate\Support\Facades\Route;
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'MIVB STIB' }}</title>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<div x-data="{ show: false, message: '' }" x-show="show" x-transition.opacity.duration.500ms
    x-transition:enter="transform ease-out duration-300" x-transition:enter-start="translate-y-5 opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transform ease-in duration-300"
    x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-5 opacity-0"
    @toast.window="
        message = $event.detail;
        show = true;
        setTimeout(() => show = false, 3000);
    "
    class="fixed bottom-6 right-6 bg-white shadow-2xl rounded-xl px-5 py-4 border border-gray-200 flex items-center gap-3 z-50">
    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
    <p class="text-gray-800 font-medium" x-text="message"></p>
</div>

<body class="bg-gray-100 min-h-screen flex" x-data="{ open: false }">

    <!-- OVERLAY (mobile only) -->
    <div x-cloak x-show="open" x-transition.opacity @click="open = false"
        class="fixed inset-0 bg-black/40 z-40 md:hidden">
    </div>

    <!-- MOBILE SIDEBAR -->
    <aside
        class="fixed left-0 top-0 h-full w-64 bg-white shadow-xl p-6 z-50 transform
           transition-transform duration-300 md:hidden"
        :class="open ? 'translate-x-0' : '-translate-x-full'" @click.stop>

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-blue-600">MIVB STIB</h2>

            <button @click="open = false" class="p-2 rounded bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('dashboard.index') }}" class="block p-3 rounded hover:bg-gray-100">
                {{ __('dashboard.dashboard') }}
            </a>

            <a href="{{ route('employees.index') }}" class="block p-3 rounded hover:bg-gray-100">
                {{ __('employees.list') }}
            </a>

            <a href="{{ route('employees.create') }}" class="block p-3 rounded hover:bg-gray-100">
                {{ __('employees.add') }}
            </a>
        </nav>

        <!-- Language switch (mobile) -->
        <div class="mt-10">
            <div class="flex items-center justify-between bg-gray-100 p-3 rounded-xl">
                <a href="{{ route('lang.switch', 'fr') }}"
                    class="{{ app()->getLocale() == 'fr' ? 'font-bold text-blue-600' : 'text-gray-600' }}">
                    FR
                </a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('lang.switch', 'nl') }}"
                    class="{{ app()->getLocale() == 'nl' ? 'font-bold text-blue-600' : 'text-gray-600' }}">
                    NL
                </a>
            </div>
        </div>

    </aside>

    <!-- DESKTOP SIDEBAR -->
    <aside class="w-64 bg-white shadow-xl p-6 hidden md:flex flex-col justify-between">

        <div>
            <h2 class="text-2xl font-bold mb-8 text-blue-600">MIVB STIB</h2>

            <nav class="space-y-2">

                <a href="{{ route('dashboard.index') }}"
                    class="flex items-center gap-3 p-3 rounded-xl transition
               {{ Route::is('dashboard') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                    </svg>
                    {{ __('dashboard.dashboard') }}
                </a>

                <a href="{{ route('employees.index') }}"
                    class="flex items-center gap-3 p-3 rounded-xl transition
               {{ Route::is('employees.index') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-width="2"
                            d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6 0a4 4 0 00-3-3.87M12 4a4 4 0 110 8 4 4 0 010-8z" />
                    </svg>
                    {{ __('employees.list') }}
                </a>

                <a href="{{ route('employees.create') }}"
                    class="flex items-center gap-3 p-3 rounded-xl transition
               {{ Route::is('employees.create') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ __('employees.add') }}
                </a>
                <div class="fixed bottom-6 right-24 z-40">


    <div class="fixed bottom-6 right-24 z-40">
    <a href="{{ route('employees.trash') }}" class="relative block">

        <!-- Icône corbeille -->
        <div class="bg-gray-800 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-xl cursor-pointer hover:bg-gray-700 transition">
            🗑️
        </div>

        <!-- Badge rouge -->
        @if($trashCount > 0)
            <div class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center shadow">
                {{ $trashCount }}
            </div>
        @endif

    </a>
</div>

</div>

            </nav>
        </div>

        <!-- Language switch (desktop) -->
        <div class="mt-10">
            <div class="flex items-center justify-between bg-gray-100 p-3 rounded-xl">
                <a href="{{ route('lang.switch', 'fr') }}"
                    class="{{ app()->getLocale() == 'fr' ? 'font-bold text-blue-600' : 'text-gray-600' }}">
                    FR
                </a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('lang.switch', 'nl') }}"
                    class="{{ app()->getLocale() == 'nl' ? 'font-bold text-blue-600' : 'text-gray-600' }}">
                    NL
                </a>
            </div>
        </div>

    </aside>

    <!-- MOBILE TOP BAR -->
    <div class="md:hidden flex items-center justify-between p-4 bg-white shadow">
        <h1 class="text-xl font-bold text-blue-600">MIVB STIB</h1>

        <button @click="open = true" class="p-2 rounded bg-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-10">
        @yield('content')
    </main>

    <div class="fixed bottom-6 right-24 z-40">
    </div>

</body>

</html>
