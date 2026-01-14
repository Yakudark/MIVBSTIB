@extends('layouts.app')

@section('content')


    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-2xl p-8">

        <h1 class="text-3xl font-bold mb-6 text-gray-800">Ajouter un salarié</h1>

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


        <form action="{{ route('employees.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block font-semibold mb-1">Nom</label>
                    <input type="text" name="nom" class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                        required>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Prénom</label>
                    <input type="text" name="prenom" class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                        required>
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1">Matricule</label>
                <input type="text" name="matricule" class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                    required>
            </div>

            <!-- POOL & STATUT INTERNE (NOUVELLE SECTION) -->
            <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500 mb-6">
                <h2 class="text-lg font-semibold text-blue-800 mb-4">📊 Assignation au Pool</h2>

                <!-- STATUT INTERNE EN PREMIER -->
                <div class="mb-6">
                    <label class="block font-semibold mb-1 text-sm">Statut Interne *</label>
                    <select name="statut_interne" id="statut_interne"
                        class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="salarié">Salarié</option>
                        <option value="PM">Project Manager (PM)</option>
                        <option value="EM">Engagement Manager (EM)</option>
                        <option value="DM">Delivery Manager (DM)</option>
                    </select>
                </div>

                <!-- POOLS - AFFICHAGE CONDITIONNEL SELON STATUT -->
                <div id="poolsSection" class="grid grid-cols-3 gap-4" style="display: none;">
                    <!-- POOL PRINCIPAL -->
                    <div>
                        <label class="block font-semibold mb-1 text-sm">Pool Principal *</label>
                        <select name="principal_id" id="principal_id"
                            class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">
                            <option value="">-- Sélectionner --</option>
                            @foreach ($poolsPrincipaux as $p)
                                <option value="{{ $p->id }}">{{ $p->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- SOUS-POOL (Visible pour Salarié/PM/EM) -->
                    <div id="sousPoolDiv" style="display: none;">
                        <label class="block font-semibold mb-1 text-sm">Sous-pool *</label>
                        <select name="sous_pool_id" id="sous_pool_id"
                            class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200" disabled>
                            <option value="">-- Sélectionner --</option>
                        </select>
                    </div>

                    <!-- SECTION (Visible pour Salarié/PM) -->
                    <div id="sectionDiv" style="display: none;">
                        <label class="block font-semibold mb-1 text-sm">Section *</label>
                        <select name="pool_id" id="pool_id"
                            class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200" disabled>
                            <option value="">-- Sélectionner --</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- PHOTO -->
            <div class="mb-4">
                <label class="block font-semibold mb-1">Photo</label>
                <input type="file" name="photo" class="w-full p-2 border rounded">
            </div>

            <button class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-700 transition">
                Ajouter le salarié
            </button>
        </form>

    </div>

    <!-- Alpine.js pour cascading dropdowns -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        document.addEventListener('alpine:init', () => {
            const statutSelect = document.getElementById('statut_interne');
            const poolsSection = document.getElementById('poolsSection');
            const principalSelect = document.getElementById('principal_id');
            const sousPoolSelect = document.getElementById('sous_pool_id');
            const sousPoolDiv = document.getElementById('sousPoolDiv');
            const sectionDiv = document.getElementById('sectionDiv');
            const poolSelect = document.getElementById('pool_id');

            // Afficher/Cacher les pools selon le statut
            statutSelect.addEventListener('change', (e) => {
                const statut = e.target.value;

                if (['salarié', 'PM', 'EM', 'DM'].includes(statut)) {
                    poolsSection.style.display = 'grid';

                    // DM: Voir que Principal
                    if (statut === 'DM') {
                        sousPoolDiv.style.display = 'none';
                        sectionDiv.style.display = 'none';
                        principalSelect.required = true;
                        sousPoolSelect.required = false;
                        poolSelect.required = false;
                    }
                    // EM: Voir Principal et Sous-pool
                    else if (statut === 'EM') {
                        sousPoolDiv.style.display = 'block';
                        sectionDiv.style.display = 'none';
                        principalSelect.required = true;
                        sousPoolSelect.required = true;
                        poolSelect.required = false;
                    }
                    // Salarié ou PM: Voir tous les 3
                    else {
                        sousPoolDiv.style.display = 'block';
                        sectionDiv.style.display = 'block';
                        principalSelect.required = true;
                        sousPoolSelect.required = true;
                        poolSelect.required = true;
                    }
                } else {
                    poolsSection.style.display = 'none';
                    principalSelect.required = false;
                    sousPoolSelect.required = false;
                    poolSelect.required = false;
                }
            });

            // Cascade Principal -> Sous-pool
            principalSelect.addEventListener('change', async (e) => {
                const principalId = e.target.value;
                sousPoolSelect.innerHTML = '<option value="">-- Sélectionner --</option>';
                poolSelect.innerHTML = '<option value="">-- Sélectionner --</option>';
                sousPoolSelect.disabled = true;
                poolSelect.disabled = true;

                if (!principalId) return;

                try {
                    const res = await fetch(`/api/sous-pools?principal_id=${principalId}`);
                    const data = await res.json();
                    sousPoolSelect.disabled = false;
                    data.sous_pools.forEach(sp => {
                        sousPoolSelect.innerHTML +=
                            `<option value="${sp.id}">${sp.nom}</option>`;
                    });
                } catch (error) {
                    console.error('Erreur:', error);
                }
            });

            // Cascade Sous-pool -> Section
            sousPoolSelect.addEventListener('change', async (e) => {
                const sousPoolId = e.target.value;
                poolSelect.innerHTML = '<option value="">-- Sélectionner --</option>';
                poolSelect.disabled = true;

                if (!sousPoolId) return;

                try {
                    const res = await fetch(`/api/sections?sous_pool_id=${sousPoolId}`);
                    const data = await res.json();
                    poolSelect.disabled = false;
                    data.sections.forEach(section => {
                        poolSelect.innerHTML +=
                            `<option value="${section.id}">${section.nom}</option>`;
                    });
                } catch (error) {
                    console.error('Erreur:', error);
                }
            });
        });
    </script>

@endsection
