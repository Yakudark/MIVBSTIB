@extends('layouts.app')

@section('content')

    <div class="max-w-6xl mx-auto relative">

        <!-- Bannière premium sobre -->
        <div class="relative h-40 rounded-2xl mb-24 bg-white shadow-inner flex items-center">

            <!-- Photo flottante (corrigée, plus jamais tronquée) -->
            <div class="absolute left-10 -bottom-8">
                @if ($employee->photo)
                    <img src="{{ asset('storage/' . $employee->photo) }}"
                        class="w-40 h-40 rounded-2xl object-cover shadow-2xl ring-4 ring-white">
                @else
                    <div
                        class="w-40 h-40 rounded-2xl bg-gray-200 flex items-center justify-center text-5xl text-gray-500 shadow-2xl ring-4 ring-white">
                        👤
                    </div>
                @endif
            </div>

            <!-- Nom centré verticalement -->
            <div class="ml-60">
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">
                    {{ $employee->prenom }} {{ $employee->nom }}
                </h1>
            </div>

        </div>

        <!-- Actions rapides -->
        <div class="flex items-center justify-end mb-10 mt-4 gap-3">

            <a href="{{ route('employees.edit', $employee) }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Modifier
            </a>

            <a href="{{ route('employees.audit-history', $employee) }}"
                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                Historique complet
            </a>

            @if ($employee->deleted_at)
                <form action="{{ route('employees.restore', $employee->id) }}" method="POST" class="inline">
                    @csrf
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Restaurer
                    </button>
                </form>
            @else
                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Supprimer
                    </button>
                </form>
            @endif

        </div>

        <!-- Carte principale -->
        <div class="backdrop-blur-xl bg-white/60 shadow-xl rounded-2xl p-8 border border-white/40 mb-10">

            <!-- Badges -->
            <div class="flex gap-3 mb-6 flex-wrap">
                <span class="px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-700">
                    {{ $employee->service }}
                </span>
                <span class="px-3 py-1 rounded-full text-sm font-medium bg-pink-100 text-pink-700">
                    {{ $employee->role_label }}
                </span>
                <span class="px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
                    Langue : {{ $employee->langue }}
                </span>
                @if ($employee->pool)
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-700">
                        {{ $employee->pool_path }}
                    </span>
                @endif
            </div>

            <!-- Onglets -->
            <div x-data="{ tab: 'infos' }">

                <div class="flex gap-6 border-b mb-6 overflow-x-auto">
                    <button @click="tab = 'infos'"
                        :class="tab === 'infos' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium whitespace-nowrap">
                        Informations
                    </button>

                    <button @click="tab = 'hierarchie'"
                        :class="tab === 'hierarchie' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium whitespace-nowrap">
                        Hiérarchie
                    </button>

                    <button @click="tab = 'absences'"
                        :class="tab === 'absences' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium whitespace-nowrap">
                        Absences
                    </button>

                    <button @click="tab = 'actions'"
                        :class="tab === 'actions' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium whitespace-nowrap">
                        Actions
                    </button>

                    <button @click="tab = 'audit'"
                        :class="tab === 'audit' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium whitespace-nowrap">
                        Modifications récentes
                    </button>
                </div>

                <!-- INFOS -->
                <div x-show="tab === 'infos'" class="space-y-6">
                    <div class="grid grid-cols-2 gap-8 text-gray-700">

                        <div>
                            <p class="font-semibold text-gray-900">Matricule</p>
                            <p class="text-gray-600">{{ $employee->matricule }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-gray-900">Service</p>
                            <p class="text-gray-600">{{ $employee->service }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-gray-900">Date de création</p>
                            <p class="text-gray-600">{{ $employee->created_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-gray-900">Dernière modification</p>
                            <p class="text-gray-600">{{ $employee->updated_at->format('d/m/Y H:i') }}</p>
                        </div>

                    </div>
                </div>

                <!-- HIERARCHIE -->
                <div x-show="tab === 'hierarchie'" class="space-y-6">
                    <div class="grid grid-cols-2 gap-8">

                        <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                            <p class="font-semibold text-blue-900 mb-2">PM Responsable</p>
                            @if ($employee->pm)
                                <p class="text-blue-700 font-medium">{{ $employee->pm->full_name }}</p>
                                <p class="text-sm text-blue-600">Matricule: {{ $employee->pm->matricule }}</p>
                            @else
                                <p class="text-blue-600 italic">Aucun PM assigné</p>
                            @endif
                        </div>

                        <div class="bg-green-50 rounded-lg p-6 border border-green-200">
                            <p class="font-semibold text-green-900 mb-2">EM Responsable</p>
                            @if ($employee->em)
                                <p class="text-green-700 font-medium">{{ $employee->em->full_name }}</p>
                                <p class="text-sm text-green-600">Matricule: {{ $employee->em->matricule }}</p>
                            @else
                                <p class="text-green-600 italic">Aucun EM assigné</p>
                            @endif
                        </div>

                        <div class="bg-purple-50 rounded-lg p-6 border border-purple-200">
                            <p class="font-semibold text-purple-900 mb-2">DM Responsable</p>
                            @if ($employee->dm)
                                <p class="text-purple-700 font-medium">{{ $employee->dm->full_name }}</p>
                                <p class="text-sm text-purple-600">Matricule: {{ $employee->dm->matricule }}</p>
                            @else
                                <p class="text-purple-600 italic">Aucun DM assigné</p>
                            @endif
                        </div>

                        <div class="bg-orange-50 rounded-lg p-6 border border-orange-200">
                            <p class="font-semibold text-orange-900 mb-2">Pool/Service</p>
                            @if ($employee->pool)
                                <p class="text-orange-700 font-medium">{{ $employee->pool->nom }}</p>
                                <p class="text-sm text-orange-600">{{ $employee->pool_path }}</p>
                                @if ($employee->pool->responsable)
                                    <p class="text-sm text-orange-600 mt-2">Responsable:
                                        {{ $employee->pool->responsable->full_name }}</p>
                                @endif
                            @else
                                <p class="text-orange-600 italic">Aucun pool assigné</p>
                            @endif
                        </div>

                    </div>

                    <!-- Tous les responsables de la hiérarchie -->
                    @if ($employee->pool)
                        <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                            <p class="font-semibold text-gray-900 mb-4">Chaîne de responsabilité du pool</p>
                            <div class="space-y-2">
                                @foreach ($employee->getPoolHierarchy() as $poolLevel)
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-400">→</span>
                                        <span class="font-medium text-gray-700">{{ $poolLevel->nom }}</span>
                                        @if ($poolLevel->responsable)
                                            <span
                                                class="text-sm text-gray-500">({{ $poolLevel->responsable->full_name }})</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- ABSENCES -->
                <div x-show="tab === 'absences'" class="mt-4">
                    @forelse($employee->absences as $absence)
                        <div class="border-b py-3">
                            <p class="font-semibold">{{ $absence->type }}</p>
                            <p class="text-sm text-gray-600">{{ $absence->date }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500">Aucune absence enregistrée.</p>
                    @endforelse
                </div>

                <!-- ACTIONS -->
                <div x-show="tab === 'actions'" class="mt-4">
                    <div class="relative border-l-2 border-gray-300 pl-6 space-y-6">
                        @forelse($employee->actions as $action)
                            <div class="relative">
                                <div class="absolute -left-3 top-1 w-3 h-3 bg-indigo-500 rounded-full"></div>
                                <p class="font-semibold text-gray-800">{{ $action->titre }}</p>
                                <p class="text-sm text-gray-500">{{ $action->created_at->format('d/m/Y') }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500">Aucune action enregistrée.</p>
                        @endforelse
                    </div>
                </div>

                <!-- AUDIT TIMELINE -->
                <div x-show="tab === 'audit'">
                    @include('components.audit-timeline', ['auditLogs' => $auditLogs])
                </div>

            </div>
        </div>

    </div>

@endsection
