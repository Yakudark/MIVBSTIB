@extends('layouts.app')

@section('content')

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Historique d'audit</h1>
            <a href="{{ route('audit.export') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                📥 Exporter en CSV
            </a>
        </div>

        <!-- Filtres -->
        <form method="GET" action="{{ route('audit.index') }}" class="bg-white rounded-lg shadow p-6 mb-8">
            <div class="grid grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                    <select name="action" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">-- Toutes --</option>
                        @foreach (\App\Models\AuditLog::ACTIONS as $key => $label)
                            <option value="{{ $key }}" {{ request('action') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Du</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Au</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Filtrer
                    </button>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if ($logs->count() > 0)
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Date</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Action</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Modèle</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Utilisateur</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Champ</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($logs as $log)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm text-gray-600">
                                    {{ $log->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-3 text-sm">
                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-medium
                                    @if ($log->action === 'create') bg-green-100 text-green-800
                                    @elseif($log->action === 'update') bg-blue-100 text-blue-800
                                    @elseif($log->action === 'delete') bg-yellow-100 text-yellow-800
                                    @elseif($log->action === 'restore') bg-purple-100 text-purple-800
                                    @else bg-red-100 text-red-800 @endif
                                ">
                                        {{ $log->getActionFrLabel() }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">
                                    {{ class_basename($log->model) }}
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">
                                    {{ $log->user?->name ?? 'Système' }}
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">
                                    {{ $log->field_name ?? '-' }}
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <a href="{{ route('audit.show', $log) }}"
                                        class="text-blue-600 hover:text-blue-800 text-sm">
                                        Détails
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="px-6 py-4 border-t">
                    {{ $logs->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500">Aucun log d'audit trouvé.</p>
                </div>
            @endif
        </div>
    </div>

@endsection
