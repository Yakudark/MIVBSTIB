@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto bg-white shadow-xl rounded-2xl p-8">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">Modifier un salarié</h1>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc ml-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('employees.update', $employee) }}" method="POST" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block font-semibold mb-1">Nom</label>
                <input type="text" name="nom"
                       class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                       value="{{ old('nom', $employee->nom) }}" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Prénom</label>
                <input type="text" name="prenom"
                       class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                       value="{{ old('prenom', $employee->prenom) }}" required>
            </div>
        </div>

        <div>
            <label class="block font-semibold mb-1">Matricule</label>
            <input type="text" name="matricule"
                   class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                   value="{{ old('matricule', $employee->matricule) }}" required>
        </div>

        <!-- POOL & STATUT INTERNE (ENCADRÉ BLEU IDENTIQUE) -->
        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500 mb-6">
            <h2 class="text-lg font-semibold text-blue-800 mb-4">📊 Assignation au Pool</h2>

            <!-- STATUT INTERNE -->
            <div class="mb-6">
                <label class="block font-semibold mb-1 text-sm">Statut Interne *</label>
                <select name="statut_interne" id="statut_interne"
                        class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200" required>
                    <option value="">-- Sélectionner --</option>
                    <option value="salarié" {{ $employee->statut_interne === 'salarié' ? 'selected' : '' }}>Salarié</option>
                    <option value="PM" {{ $employee->statut_interne === 'PM' ? 'selected' : '' }}>Project Manager (PM)</option>
                    <option value="EM" {{ $employee->statut_interne === 'EM' ? 'selected' : '' }}>Engagement Manager (EM)</option>
                    <option value="DM" {{ $employee->statut_interne === 'DM' ? 'selected' : '' }}>Delivery Manager (DM)</option>
                </select>
            </div>

            <!-- POOLS -->
            <div id="poolsSection" class="grid grid-cols-3 gap-4">

                <!-- POOL PRINCIPAL -->
                <div>
                    <label class="block font-semibold mb-1 text-sm">Pool Principal *</label>
                    <select name="principal_id" id="principal_id"
                            class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">
                        <option value="">-- Sélectionner --</option>
                        @foreach ($poolsPrincipaux as $p)
                            <option value="{{ $p->id }}"
                                {{ $currentPrincipal && $currentPrincipal->id === $p->id ? 'selected' : '' }}>
                                {{ $p->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- SOUS-POOL -->
                <div id="sousPoolDiv">
                    <label class="block font-semibold mb-1 text-sm">Sous-pool *</label>
                    <select name="sous_pool_id" id="sous_pool_id"
                            class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">
                        @if($currentSousPool)
                            <option value="{{ $currentSousPool->id }}" selected>{{ $currentSousPool->nom }}</option>
                        @else
                            <option value="">-- Sélectionner --</option>
                        @endif
                    </select>
                </div>

                <!-- SECTION -->
                <div id="sectionDiv">
                    <label class="block font-semibold mb-1 text-sm">Section *</label>
                    <select name="pool_id" id="pool_id"
                            class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">
                        @if($employee->pool && $employee->pool->niveau === 3)
                            <option value="{{ $employee->pool->id }}" selected>{{ $employee->pool->nom }}</option>
                        @else
                            <option value="">-- Sélectionner --</option>
                        @endif
                    </select>
                </div>

            </div>
        </div>

        <!-- PHOTO -->
        <div>
            <label class="block font-semibold mb-1">Photo</label>
            <input type="file" name="photo" class="w-full p-2 border rounded">
        </div>

        <button class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-700 transition">
            Mettre à jour
        </button>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const statut = document.getElementById('statut_interne');
    const poolsSection = document.getElementById('poolsSection');
    const principal = document.getElementById('principal_id');
    const sousPool = document.getElementById('sous_pool_id');
    const section = document.getElementById('pool_id');

    const sousPoolDiv = document.getElementById('sousPoolDiv');
    const sectionDiv = document.getElementById('sectionDiv');

    function updateVisibility() {
        const value = statut.value;

        poolsSection.style.display = 'grid';

        if (value === 'DM') {
            sousPoolDiv.style.display = 'none';
            sectionDiv.style.display = 'none';
        } else if (value === 'EM') {
            sousPoolDiv.style.display = 'block';
            sectionDiv.style.display = 'none';
        } else {
            sousPoolDiv.style.display = 'block';
            sectionDiv.style.display = 'block';
        }
    }

    statut.addEventListener('change', updateVisibility);
    updateVisibility();

    principal.addEventListener('change', function () {
        fetch(`/api/sous-pools?principal_id=${this.value}`)
            .then(res => res.json())
            .then(data => {
                sousPool.innerHTML = '<option value="">-- Sélectionner --</option>';
                data.sous_pools.forEach(sp => {
                    sousPool.innerHTML += `<option value="${sp.id}">${sp.nom}</option>`;
                });
                section.innerHTML = '<option value="">-- Sélectionner --</option>';
            });
    });

    sousPool.addEventListener('change', function () {
        fetch(`/api/sections?sous_pool_id=${this.value}`)
            .then(res => res.json())
            .then(data => {
                section.innerHTML = '<option value="">-- Sélectionner --</option>';
                data.sections.forEach(sec => {
                    section.innerHTML += `<option value="${sec.id}">${sec.nom}</option>`;
                });
            });
    });

});
</script>

@endsection
