@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Assigner un Pool à {{ $employee->full_name }}</h1>

        <form action="{{ route('employees.assign-pool.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- STATUT INTERNE -->
                <div>
                    <label for="statut_interne" class="block text-sm font-medium text-gray-700 mb-2">
                        Statut Interne *
                    </label>
                    <select name="statut_interne" id="statut_interne"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required>
                        <option value="">-- Sélectionner un statut --</option>
                        @foreach ($statutsInternes as $code => $label)
                            <option value="{{ $code }}" @if ($employee->statut_interne === $code) selected @endif>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('statut_interne')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- POOL ACTUEL (INFO) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pool Actuel</label>
                    <div class="px-4 py-2 bg-gray-100 rounded-lg text-gray-700">
                        @if ($currentPool)
                            <p><strong>{{ $currentPool->nom }}</strong></p>
                            <p class="text-sm text-gray-600">{{ $currentPool->getFullPath() }}</p>
                        @else
                            <p class="text-gray-500 italic">Aucun pool assigné</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- === ÉTAPE 1 : SÉLECTION DU POOL PRINCIPAL === -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                <h2 class="text-xl font-semibold mb-4 text-blue-600">Étape 1 : Pool Principal</h2>

                <div>
                    <label for="principal_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Choisir un pool principal (Delta, Epsilon…) *
                    </label>
                    <select name="principal_id" id="principal_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required @change="onPrincipalChange">
                        <option value="">-- Sélectionner un pool --</option>
                        @foreach ($poolsPrincipaux as $principal)
                            <option value="{{ $principal->id }}" @if ($currentPrincipal && $currentPrincipal->id === $principal->id) selected @endif>
                                {{ $principal->nom }} ({{ $principal->children->count() }} sous-pools)
                            </option>
                        @endforeach
                    </select>
                    @error('principal_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- === ÉTAPE 2 : SÉLECTION DU SOUS-POOL === -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6"
                :class="!principal_id && 'opacity-50 pointer-events-none'">
                <h2 class="text-xl font-semibold mb-4 text-blue-600">Étape 2 : Sous-pool</h2>

                <div>
                    <label for="sous_pool_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Choisir un sous-pool (1, 2, 3…) *
                    </label>
                    <select name="sous_pool_id" id="sous_pool_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required @change="onSousPoolChange" :disabled="!principal_id">
                        <option value="">-- Sélectionner un sous-pool --</option>
                        @if ($currentSousPool)
                            <option value="{{ $currentSousPool->id }}" selected>{{ $currentSousPool->nom }}</option>
                        @endif
                    </select>
                    @error('sous_pool_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- === ÉTAPE 3 : SÉLECTION DE LA SECTION === -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6"
                :class="!sous_pool_id && 'opacity-50 pointer-events-none'">
                <h2 class="text-xl font-semibold mb-4 text-blue-600">Étape 3 : Section</h2>

                <div>
                    <label for="section_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Choisir une section (ex: Delta 1-2) *
                    </label>
                    <select name="section_id" id="section_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required :disabled="!sous_pool_id">
                        <option value="">-- Sélectionner une section --</option>
                        @if ($currentPool && $currentPool->niveau === \App\Models\Pool::NIVEAU_SECTION)
                            <option value="{{ $currentPool->id }}" selected>{{ $currentPool->nom }}</option>
                        @endif
                    </select>
                    @error('section_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- BOUTONS -->
            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    ✓ Assigner au Pool
                </button>
                <a href="{{ route('employees.show', $employee) }}"
                    class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition">
                    ✕ Annuler
                </a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('poolAssignment', () => ({
                principal_id: '{{ $currentPrincipal->id ?? '' }}',
                sous_pool_id: '{{ $currentSousPool->id ?? '' }}',

                async onPrincipalChange(event) {
                    this.principal_id = event.target.value;
                    this.sous_pool_id = '';
                    document.getElementById('sous_pool_id').innerHTML =
                        '<option value="">-- Sélectionner un sous-pool --</option>';
                    document.getElementById('section_id').innerHTML =
                        '<option value="">-- Sélectionner une section --</option>';

                    if (!this.principal_id) return;

                    try {
                        const res = await fetch(
                            `{{ route('api.sous-pools') }}?principal_id=${this.principal_id}`);
                        const data = await res.json();

                        let options = '<option value="">-- Sélectionner un sous-pool --</option>';
                        data.sous_pools.forEach(sp => {
                            options += `<option value="${sp.id}">${sp.nom}</option>`;
                        });
                        document.getElementById('sous_pool_id').innerHTML = options;
                    } catch (error) {
                        console.error('Erreur:', error);
                    }
                },

                async onSousPoolChange(event) {
                    this.sous_pool_id = event.target.value;
                    document.getElementById('section_id').innerHTML =
                        '<option value="">-- Sélectionner une section --</option>';

                    if (!this.sous_pool_id) return;

                    try {
                        const res = await fetch(
                            `{{ route('api.sections') }}?sous_pool_id=${this.sous_pool_id}`);
                        const data = await res.json();

                        let options = '<option value="">-- Sélectionner une section --</option>';
                        data.sections.forEach(section => {
                            options +=
                                `<option value="${section.id}">${section.nom}</option>`;
                        });
                        document.getElementById('section_id').innerHTML = options;
                    } catch (error) {
                        console.error('Erreur:', error);
                    }
                }
            }));
        });
    </script>

    <!-- Initialiser Alpine -->
    <div x-data="poolAssignment()" x-cloak class="hidden">
        {{-- Alpine initialisation passive --}}
    </div>
@endsection
