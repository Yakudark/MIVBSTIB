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
        <div class="flex items-center justify-between mb-10 mt-4">

    <!-- BADGE STATUT PREMIUM -->
    <span class="inline-flex items-center px-3 py-1.5 text-sm font-semibold rounded-full shadow-sm
        @class([
            'bg-gray-100 text-gray-700 border border-gray-300' => $employee->statut_interne === 'salarié',
            'bg-yellow-100 text-yellow-800 border border-yellow-300' => $employee->statut_interne === 'PM',
            'bg-blue-100 text-blue-800 border border-blue-300' => $employee->statut_interne === 'EM',
            'bg-purple-100 text-purple-800 border border-purple-300' => $employee->statut_interne === 'DM',
        ])">
        {{ strtoupper($employee->statut_interne) }}
    </span>

    <!-- BOUTONS -->
    <div class="flex items-center gap-3">

        <a href="{{ route('employees.edit', $employee) }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Modifier
        </a>

        @if ($employee->deleted_at)
            <form action="{{ route('employees.restore', $employee->id) }}" method="POST">
                @csrf
                <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    Restaurer
                </button>
            </form>
        @else
            <form action="{{ route('employees.destroy', $employee) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    Supprimer
                </button>
            </form>
        @endif

    </div>

</div>


        <!-- Carte glassmorphism -->
        <div class="backdrop-blur-xl bg-white/60 shadow-xl rounded-2xl p-8 border border-white/40 mb-10">



            <!-- Onglets -->
            <div x-data="{ tab: 'infos' }">

                <div class="flex gap-6 border-b mb-6">
                    <button @click="tab = 'infos'"
                        :class="tab === 'infos' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium">
                        Informations
                    </button>

                    <button @click="tab = 'absences'"
                        :class="tab === 'absences' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium">
                        Absences
                    </button>

                    <button @click="tab = 'actions'"
                        :class="tab === 'actions' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium">
                        Actions
                    </button>

                    <button @click="tab = 'documents'"
                        :class="tab === 'documents' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium">
                        Documents
                    </button>

                    <button @click="tab = 'notes'"
                        :class="tab === 'notes' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500'"
                        class="pb-2 font-medium">
                        Notes internes
                    </button>
                </div>

                <!-- INFOS -->
                <div x-show="tab === 'infos'" class="grid grid-cols-2 gap-8 text-gray-700">

                    <div>
                        <p class="font-semibold text-gray-900">Matricule</p>
                        <p>{{ $employee->matricule }}</p>
                    </div>

                    <div>
                        <p class="font-semibold text-gray-900">Statut Interne</p>
                        <p class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700 w-fit">
                            {{ $employee->statut_interne ?? 'Non défini' }}
                        </p>
                    </div>

                    <div>
                        <p class="font-semibold text-gray-900">Pool Assigné</p>
                        @if ($employee->pool)
                            <p class="px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700 w-fit">
                                {{ $employee->pool->nom }}
                            </p>
                            @if ($employee->pool->parent)
                                <p class="text-sm text-gray-500 mt-2">{{ $employee->pool->getFullPath() }}</p>
                            @endif
                        @else
                            <p class="px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-500 w-fit">
                                Non assigné
                            </p>
                        @endif
                    </div>

                    <!-- MANAGERS ASSIGNÉS -->
                    {{-- BADGE DU STATUT --}}

<div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
    <h2 class="text-lg font-semibold text-gray-800 mb-3">📌 Managers</h2>

    <ul class="space-y-2 text-gray-700">

        {{-- PM visible seulement si ce n’est pas un PM --}}
        @if($employee->statut_interne !== 'PM' && $employee->pm)
            <li><strong>PM :</strong> {{ $employee->pm->prenom }} {{ $employee->pm->nom }}</li>
        @endif

        {{-- EM visible pour salarié et PM --}}
        @if(in_array($employee->statut_interne, ['salarié', 'PM']) && $employee->em)
            <li><strong>EM :</strong> {{ $employee->em->prenom }} {{ $employee->em->nom }}</li>
        @endif

        {{-- DM visible pour salarié, PM, EM --}}
        @if(in_array($employee->statut_interne, ['salarié', 'PM', 'EM']) && $employee->dm)
            <li><strong>DM :</strong> {{ $employee->dm->prenom }} {{ $employee->dm->nom }}</li>
        @endif

    </ul>
</div>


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

                <!-- ACTIONS (TIMELINE) -->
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

                <!-- DOCUMENTS -->
                <div x-show="tab === 'documents'" class="mt-4 grid grid-cols-2 gap-4">
                    @forelse($employee->documents ?? [] as $doc)
                        <div class="p-4 bg-gray-50 rounded-xl shadow hover:shadow-md transition cursor-pointer">
                            <p class="font-medium text-gray-800">{{ $doc->nom }}</p>
                            <p class="text-sm text-gray-500">{{ $doc->created_at->format('d/m/Y') }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500">Aucun document.</p>
                    @endforelse
                </div>

                <!-- NOTES -->
                <div x-show="tab === 'notes'" class="mt-4">
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($employee->notes ?? 'Aucune note pour le moment.')) !!}
                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
