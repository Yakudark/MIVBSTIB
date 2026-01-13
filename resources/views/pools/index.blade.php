@extends('layouts.app')

@section('content')

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Gestion des Pools/Services</h1>
            <a href="{{ route('pools.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + Créer un pool
            </a>
        </div>

        @if ($pools->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($pools as $pool)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6 border-l-4 border-blue-500">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h2 class="text-xl font-bold text-gray-900">{{ $pool->nom }}</h2>
                                <p class="text-sm text-gray-600 mt-1">{{ $pool->slug }}</p>

                                @if ($pool->parent)
                                    <p class="text-sm text-gray-500 mt-2">
                                        <span class="font-medium">Parent:</span> {{ $pool->parent->nom }}
                                    </p>
                                @endif

                                @if ($pool->responsable)
                                    <p class="text-sm text-gray-500 mt-1">
                                        <span class="font-medium">Responsable:</span> {{ $pool->responsable->full_name }}
                                    </p>
                                @endif

                                <p class="text-sm text-gray-500 mt-2">
                                    <span class="font-medium">Employés:</span> {{ $pool->employees()->count() }}
                                </p>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('pools.show', $pool) }}"
                                    class="px-3 py-1 text-sm bg-blue-100 text-blue-600 rounded hover:bg-blue-200">
                                    Voir
                                </a>
                                <a href="{{ route('pools.edit', $pool) }}"
                                    class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded hover:bg-gray-200">
                                    Éditer
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-gray-50 rounded-lg">
                <p class="text-gray-500 text-lg">Aucun pool créé pour le moment.</p>
            </div>
        @endif
    </div>

@endsection
