<aside class="w-64 bg-white border-r min-h-screen px-6 py-8">
    <div class="text-xl font-bold text-blue-600 mb-10">
        MIVB STIB
    </div>

    <nav class="space-y-4 text-sm">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 text-gray-700 hover:text-blue-600 font-medium">
            🏠 Tableau de bord
        </a>

        <a href="{{ route('employees.index') }}"
           class="flex items-center gap-3 text-gray-700 hover:text-blue-600">
            👥 Liste des salariés
        </a>

        <a href="{{ route('employees.create') }}"
           class="flex items-center gap-3 text-gray-700 hover:text-blue-600">
            ➕ Ajouter un salarié
        </a>
    </nav>
</aside>
