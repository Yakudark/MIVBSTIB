@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Gestion des Pools Hiérarchiques</h1>
            <a href="{{ route('pools.create') }}"
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                + Créer un Pool
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <!-- AFFICHAGE HIÉRARCHIQUE -->
        @forelse($poolsPrincipaux as $principal)
            <div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-blue-500">
                <!-- POOL PRINCIPAL -->
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-blue-700">{{ $principal->nom }}</h2>
                        <p class="text-gray-600 text-sm mt-1">
                            📊 {{ $principal->employees->count() }} salarié(s)
                            | 📁 {{ $principal->children->count() }} sous-pool(s)
                        </p>
                        @if ($principal->description)
                            <p class="text-gray-700 mt-2">{{ $principal->description }}</p>
                        @endif
                        @if ($principal->responsable)
                            <p class="text-sm text-gray-600 mt-1">
                                <strong>Responsable:</strong> {{ $principal->responsable->full_name }}
                            </p>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('pools.show', $principal) }}"
                            class="px-3 py-1 bg-blue-100 text-blue-700 rounded text-sm hover:bg-blue-200">
                            Voir
                        </a>
                        <a href="{{ route('pools.edit', $principal) }}"
                            class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded text-sm hover:bg-yellow-200">
                            Éditer
                        </a>
                    </div>
                </div>

                <!-- SOUS-POOLS -->
                @forelse($principal->children as $sousPool)
                    <div class="ml-6 border-l-2 border-yellow-400 pl-6 py-4 mb-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-yellow-700">{{ $sousPool->nom }}</h3>
                                <p class="text-gray-600 text-sm mt-1">
                                    📊 {{ $sousPool->employees->count() }} salarié(s)
                                    | 📁 {{ $sousPool->children->count() }} section(s)
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('pools.show', $sousPool) }}"
                                    class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded text-sm hover:bg-yellow-200">
                                    Voir
                                </a>
                                <a href="{{ route('pools.edit', $sousPool) }}"
                                    class="px-3 py-1 bg-orange-100 text-orange-700 rounded text-sm hover:bg-orange-200">
                                    Éditer
                                </a>
                            </div>
                        </div>

                        <!-- SECTIONS -->
                        @forelse($sousPool->children as $section)
                            <div class="ml-6 border-l-2 border-green-400 pl-6 py-3 mt-3">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h4 class="text-base font-medium text-green-700">{{ $section->nom }}</h4>
                                        <p class="text-gray-600 text-sm mt-1">
                                            📊 {{ $section->employees->count() }} salarié(s)
                                        </p>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('pools.show', $section) }}"
                                            class="px-3 py-1 bg-green-100 text-green-700 rounded text-sm hover:bg-green-200">
                                            Voir
                                        </a>
                                        <a href="{{ route('pools.edit', $section) }}"
                                            class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded text-sm hover:bg-emerald-200">
                                            Éditer
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-400 italic ml-6 mt-3">Aucune section</p>
                        @endforelse
                    </div>
                @empty
                    <p class="text-gray-400 italic ml-6">Aucun sous-pool</p>
                @endforelse
            </div>
        @empty
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <p class="text-yellow-700">Aucun pool créé. <a href="{{ route('pools.create') }}"
                        class="underline font-semibold">Créer le premier pool</a></p>
            </div>
        @endforelse

        <!-- PAGINATION -->
        @if ($poolsPrincipaux->hasPages())
            <div class="mt-6">
                {{ $poolsPrincipaux->links() }}
            </div>
        @endif
    </div>
@endsection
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
