@extends('layouts.app')

@section('content')

    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">🔧 Test du Système RH</h1>

        <!-- Statistiques -->
        <div class="grid grid-cols-4 gap-6 mb-8">
            <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                <p class="text-sm text-blue-600 font-medium">Pools</p>
                <p class="text-3xl font-bold text-blue-900">{{ $pools_count }}</p>
            </div>
            <div class="bg-green-50 rounded-lg p-6 border border-green-200">
                <p class="text-sm text-green-600 font-medium">Employés</p>
                <p class="text-3xl font-bold text-green-900">{{ $employees_count }}</p>
            </div>
            <div class="bg-purple-50 rounded-lg p-6 border border-purple-200">
                <p class="text-sm text-purple-600 font-medium">Logs d'Audit</p>
                <p class="text-3xl font-bold text-purple-900">{{ $audit_logs_count }}</p>
            </div>
            <div class="bg-orange-50 rounded-lg p-6 border border-orange-200">
                <p class="text-sm text-orange-600 font-medium">Status</p>
                <p class="text-3xl font-bold text-orange-900">✅</p>
            </div>
        </div>

        <!-- Actions de test -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Actions de Test</h2>
            <div class="flex gap-3">
                <form action="{{ route('test.create') }}" method="POST" class="inline">
                    @csrf
                    <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        ✏️ Créer Données Test
                    </button>
                </form>
                <form action="{{ route('test.simulate') }}" method="POST" class="inline">
                    @csrf
                    <button class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        📊 Simuler Changements
                    </button>
                </form>
                <form action="{{ route('test.cleanup') }}" method="POST" class="inline">
                    @csrf
                    <button class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        🗑️ Nettoyer Test
                    </button>
                </form>
            </div>
        </div>

        <!-- Hiérarchie des pools -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Hiérarchie des Pools</h2>
            <div class="grid grid-cols-2 gap-4 mb-4">
                @foreach ($hierarchy_stats as $niveau => $count)
                    <div class="text-sm">
                        <span class="font-medium">{{ ucfirst($niveau) }}:</span>
                        <span class="text-gray-600">{{ $count }} pool(s)</span>
                    </div>
                @endforeach
            </div>

            @if ($pools_sample->count() > 0)
                <div class="space-y-2">
                    @foreach ($pools_sample as $pool)
                        <div class="p-3 bg-gray-50 rounded border border-gray-200">
                            <p class="font-medium text-gray-900">{{ $pool->nom }}</p>
                            <p class="text-sm text-gray-600">
                                Slug: {{ $pool->slug }} | Niveau: {{ $pool->niveau }}
                                @if ($pool->responsable)
                                    | Responsable: {{ $pool->responsable->full_name }}
                                @endif
                            </p>
                            <p class="text-sm text-gray-500">Enfants: {{ $pool->children->count() }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">Aucun pool créé. Cliquez sur "Créer Données Test".</p>
            @endif
        </div>

        <!-- Statistiques des employés -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Statistiques Employés</h2>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <span class="font-medium">Total:</span>
                    <span class="text-gray-600">{{ $employee_stats['total'] }}</span>
                </div>
                <div>
                    <span class="font-medium">Avec PM:</span>
                    <span class="text-gray-600">{{ $employee_stats['with_pm'] }}</span>
                </div>
                <div>
                    <span class="font-medium">Avec EM:</span>
                    <span class="text-gray-600">{{ $employee_stats['with_em'] }}</span>
                </div>
                <div>
                    <span class="font-medium">Avec DM:</span>
                    <span class="text-gray-600">{{ $employee_stats['with_dm'] }}</span>
                </div>
                <div>
                    <span class="font-medium">Avec Pool:</span>
                    <span class="text-gray-600">{{ $employee_stats['with_pool'] }}</span>
                </div>
            </div>

            @if ($employees_sample->count() > 0)
                <div class="space-y-2">
                    @foreach ($employees_sample as $employee)
                        <div class="p-3 bg-gray-50 rounded border border-gray-200">
                            <p class="font-medium text-gray-900">{{ $employee->full_name }}</p>
                            <p class="text-sm text-gray-600">
                                Matricule: {{ $employee->matricule }} | Rôle: {{ $employee->role_label }}
                                @if ($employee->pool)
                                    | Pool: {{ $employee->pool->nom }}
                                @endif
                            </p>
                            <p class="text-sm text-gray-500">
                                PM: {{ $employee->pm?->full_name ?? 'N/A' }} |
                                EM: {{ $employee->em?->full_name ?? 'N/A' }} |
                                DM: {{ $employee->dm?->full_name ?? 'N/A' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Logs d'audit récents -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Logs d'Audit Récents</h2>

            @if ($audit_logs_sample->count() > 0)
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-medium">Date</th>
                            <th class="px-4 py-2 text-left font-medium">Action</th>
                            <th class="px-4 py-2 text-left font-medium">Modèle</th>
                            <th class="px-4 py-2 text-left font-medium">Champ</th>
                            <th class="px-4 py-2 text-left font-medium">Utilisateur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($audit_logs_sample as $log)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 text-gray-600">{{ $log->created_at->format('d/m H:i') }}</td>
                                <td class="px-4 py-2">
                                    <span
                                        class="px-2 py-1 rounded text-xs font-medium
                                    @if ($log->action === 'create') bg-green-100 text-green-800
                                    @elseif($log->action === 'update') bg-blue-100 text-blue-800
                                    @elseif($log->action === 'delete') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif
                                ">
                                        {{ $log->getActionFrLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-gray-600">{{ class_basename($log->model) }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $log->field_name ?? '-' }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $log->user?->name ?? 'Système' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500">Aucun log d'audit. Les logs s'afficheront après les changements.</p>
            @endif
        </div>

        <div class="mt-8 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
            <p class="text-yellow-800">
                <strong>⚠️ ATTENTION:</strong> Cette page est à usage de développement uniquement.
                À supprimer en production!
            </p>
        </div>
    </div>

@endsection
