<x-app-layout>
<div x-data="{ search: '' }">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">
            Tableau de bord PM — {{ $pm->prenom }} {{ $pm->nom }}
        </h1>

        <p class="text-gray-600 mt-1">
            Vous gérez {{ $employees->count() }} salariés
        </p>
    </div>

    <!-- BARRE DE RECHERCHE -->
    <div class="mb-6">
        <input type="text"
               x-model="search"
               placeholder="Rechercher un salarié..."
               class="px-4 py-2 border rounded-lg w-80 shadow-sm">
    </div>

    <!-- GRILLE SCROLLABLE -->
    <div class="overflow-x-auto pb-4">
        <div class="grid grid-cols-4 gap-6 min-w-max">

            @foreach($employees as $employee)
                <div x-show="('{{ strtolower($employee->prenom . ' ' . $employee->nom) }}')
                    .includes(search.toLowerCase())"
                    class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition w-64">

                    <!-- PHOTO -->
                    <img src="{{ $employee->photo ?? 'https://via.placeholder.com/150' }}"
                         class="w-20 h-20 rounded-full mx-auto mb-4 object-cover">

                    <!-- NOM -->
                    <h3 class="text-lg font-semibold text-center">
                        {{ $employee->prenom }} {{ $employee->nom }}
                    </h3>

                    <!-- POOL -->
                    <p class="text-center text-gray-500 text-sm">
                        {{ $employee->pool->nom ?? 'Non assigné' }}
                    </p>

                    <!-- BOUTON -->
                    <div class="mt-4 text-center">
                        <a href="{{ route('employees.show', $employee) }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Voir fiche
                        </a>
                    </div>

                </div>
            @endforeach

        </div>
    </div>

</div>

</x-app-layout>

