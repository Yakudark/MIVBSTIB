@extends('layouts.app')

@section('content')

    <div class="space-y-8">

        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white shadow-lg rounded-xl p-6">
                <h2 class="text-lg font-semibold text-gray-700">Salariés</h2>
                <p class="text-3xl font-bold mt-2 text-blue-600">{{ $employeesCount }}</p>
            </div>

            <div class="bg-white shadow-lg rounded-xl p-6">
                <h2 class="text-lg font-semibold text-gray-700">Absences du jour</h2>
                <p class="text-3xl font-bold mt-2 text-red-500">0</p>
            </div>

            <div class="bg-white shadow-lg rounded-xl p-6">
                <h2 class="text-lg font-semibold text-gray-700">Actions en attente</h2>
                <p class="text-3xl font-bold mt-2 text-yellow-500">0</p>
            </div>

        </div>

        <!-- Section -->
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Bienvenue sur votre espace</h2>
            <p class="text-gray-600">
                Utilisez le menu à gauche pour naviguer entre les salariés, les absences et les actions.
            </p>
        </div>

    </div>

@endsection
