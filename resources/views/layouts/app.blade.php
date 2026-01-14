<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased">

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Contenu principal --}}
    <main class="flex-1 bg-gray-100">
    <div class="max-w-7xl mx-auto px-8 py-8">
        @yield('content')
    </div>
</main>

</div>

</body>
</html>
