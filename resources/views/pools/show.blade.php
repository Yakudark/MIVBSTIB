@extends('layouts.app')

@section('content')

    <div class="max-w-6xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('pools.index') }}" class="text-blue-600 hover:text-blue-800">← Retour</a>
            <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $pool->nom }}</h1>
        </div>

        <div class="grid grid-cols-3 gap-6 mb-8">
            <!-- Infos générales -->
            <div class="col-span-2 bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Informations</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Slug</label>
                        <p class="text-gray-600">{{ $pool->slug }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <p class="text-gray-600">{{ $pool->description ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Niveau</label>
                        <p class="text-gray-600">{{ $pool->niveau }}</p>
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <a href="{{ route('pools.edit', $pool) }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Éditer
                    </a>
                    <form action="{{ route('pools.destroy', $pool) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button"
                            onclick="confirmDelete({{ $pool->children()->count() }}, {{ $pool->employees()->count() }})"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg shadow p-6 border border-blue-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Statistiques</h3>

                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Employés</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $pool->employees()->count() }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Sous-pools</p>
                        <p class="text-2xl font-bold text-indigo-600">{{ $pool->children()->count() }}</p>
                    </div>

                    @if ($pool->responsable)
                        <div class="pt-3 border-t border-blue-200">
                            <p class="text-sm text-gray-600">Responsable</p>
                            <p class="font-medium text-gray-900">{{ $pool->responsable->full_name }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Hiérarchie -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Chaîne hiérarchique</h2>

            <div class="flex items-center gap-2">
                @forelse($hierarchy as $level)
                    <div>
                        @if (!$loop->first)
                            <span class="text-gray-400 mx-2">→</span>
                        @endif
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded font-medium">
                            {{ $level->nom }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500">Pool racine</p>
                @endforelse
            </div>
        </div>

        <!-- Employés du pool -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Employés assignés ({{ $pool->employees()->count() }})</h2>

            @if ($pool->employees()->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nom</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Matricule</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Rôle</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pool->employees as $employee)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-900">{{ $employee->full_name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $employee->matricule }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $employee->role_label }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('employees.show', $employee) }}"
                                            class="text-blue-600 hover:text-blue-800 text-sm">
                                            Voir
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Aucun employé assigné à ce pool.</p>
            @endif
        </div>
    </div>

    <script>
        function confirmDelete(childrenCount, employeesCount) {
            let message = 'Êtes-vous sûr de vouloir supprimer ce pool ?\n\n';

            if (childrenCount > 0) {
                message += `⚠️ ${childrenCount} sous-pool(s) sera/seront SUPPRIMÉS\n`;
            }

            if (employeesCount > 0) {
                message += `⚠️ ${employeesCount} salarié(s) sera/seront DÉTACHÉ(S) du pool\n`;
            }

            message += '\nCette action est IRRÉVERSIBLE.';

            if (confirm(message)) {
                event.target.closest('form').submit();
            }
        }
    </script>

@endsection
