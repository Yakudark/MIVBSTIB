@extends('layouts.app')

@section('content')
    {{-- HEADER --}}
    <h1 class="text-3xl font-bold text-gray-900 mb-8">
        Dashboard
    </h1>

    {{-- STATS CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
            <h2 class="text-sm font-semibold text-gray-600">Employés</h2>
            <p class="text-3xl font-bold text-blue-600 mt-2">
                {{ $employeesCount }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
            <h2 class="text-sm font-semibold text-gray-600">Pools</h2>
            <p class="text-3xl font-bold text-green-600 mt-2">
                {{ $poolsCount ?? 0 }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-500">
            <h2 class="text-sm font-semibold text-gray-600">Managers</h2>
            <p class="text-3xl font-bold text-purple-600 mt-2">
                {{ $managersCount ?? 0 }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
            <h2 class="text-sm font-semibold text-gray-600">Absences</h2>
            <p class="text-3xl font-bold text-yellow-600 mt-2">
                0
            </p>
        </div>

    </div>

    {{-- HIÉRARCHIE DES POOLS --}}
    <div class="bg-white rounded-xl shadow p-6 mb-10">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">
                📊 Hiérarchie des Pools
            </h2>

            <a href="{{ route('pools.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                + Nouveau Pool
            </a>

        </div>

        {{-- CONTENU POOLS (placeholder) --}}
        <div class="space-y-6">
            @foreach ($poolsPrincipaux as $principal)
                <div class="bg-blue-50 rounded-lg p-4">
                    <h3 class="text-lg font-bold text-blue-800 mb-2">
                        {{ $principal->nom }}
                    </h3>

                    @foreach ($principal->children as $sousPool)
                        <div class="ml-4 mb-2">
                            <h4 class="text-md font-semibold text-blue-700">
                                {{ $sousPool->nom }}
                            </h4>

                            @foreach ($sousPool->children as $section)
                                <div class="ml-6 flex justify-between items-center text-sm text-gray-700">
                                    <span>{{ $section->nom }}</span>
                                    <span class="font-semibold text-gray-900">
                                        {{ $section->employees->count() }} empl.
                                    </span>
                                </div>
                            @endforeach


                        </div>
                    @endforeach

                </div>
            @endforeach
        </div>

    </div>

    {{-- BAS DU DASHBOARD --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- DISTRIBUTION --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">
                Distribution par statut
            </h2>

            <ul class="space-y-3 text-sm">
                <li class="flex justify-between">
                    <span>Salarié</span>
                    <span class="font-semibold">{{ $statsByStatus['salarié'] }}</span>
                </li>
                <li class="flex justify-between">
                    <span>PM</span>
                    <span class="font-semibold">{{ $statsByStatus['PM'] }}</span>
                </li>
                <li class="flex justify-between">
                    <span>EM</span>
                    <span class="font-semibold">{{ $statsByStatus['EM'] }}</span>
                </li>
                <li class="flex justify-between">
                    <span>DM</span>
                    <span class="font-semibold">{{ $statsByStatus['DM'] }}</span>
                </li>
            </ul>
        </div>

        {{-- ACTIONS RAPIDES --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">
                ⚡ Actions Rapides
            </h2>

            <div class="space-y-3 text-sm">
                <a href="#" class="block bg-blue-50 text-blue-700 p-3 rounded-lg">
                    ➕ Ajouter un salarié
                </a>

                <a href="{{ route('pools.index') }}"
                    class="block bg-green-50 text-green-700 p-3 rounded-lg hover:bg-green-100">
                    🗂️ Gérer les Pools
                </a>


                <a href="#" class="block bg-purple-50 text-purple-700 p-3 rounded-lg">
                    👥 Liste des Salariés
                </a>

                <a href="#" class="block bg-yellow-50 text-yellow-700 p-3 rounded-lg">
                    📝 Audit & Historique
                </a>
            </div>
        </div>

    </div>
@endsection
