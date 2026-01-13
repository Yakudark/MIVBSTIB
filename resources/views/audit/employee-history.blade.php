@extends('layouts.app')

@section('content')

    <div class="max-w-4xl mx-auto">
        <a href="{{ route('employees.show', $employee) }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">
            ← Retour à la fiche de {{ $employee->full_name }}
        </a>

        <h1 class="text-3xl font-bold text-gray-900 mt-2 mb-8">Historique complet - {{ $employee->full_name }}</h1>

        @if ($logs->count() > 0)
            <div class="space-y-4">
                @foreach ($logs as $log)
                    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <p class="font-semibold text-gray-900">
                                    {{ $log->getActionFrLabel() }}
                                    @if ($log->field_name)
                                        <span class="text-sm text-gray-600">- {{ $log->field_name }}</span>
                                    @endif
                                </p>
                                <p class="text-sm text-gray-600 mt-1">
                                    par {{ $log->user?->name ?? 'Système' }}
                                </p>
                            </div>
                            <span class="text-xs text-gray-500">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                                ({{ $log->created_at->diffForHumans() }})
                            </span>
                        </div>

                        @if ($log->old_value || $log->new_value)
                            <div class="grid grid-cols-2 gap-4 mt-4 text-sm pt-4 border-t border-gray-200">
                                @if ($log->old_value)
                                    <div>
                                        <p class="text-gray-600 font-medium mb-2">Valeur précédente :</p>
                                        <p
                                            class="text-red-600 font-mono text-xs bg-red-50 p-3 rounded overflow-auto max-h-32">
                                            {{ $log->old_value }}
                                        </p>
                                    </div>
                                @endif
                                @if ($log->new_value)
                                    <div>
                                        <p class="text-gray-600 font-medium mb-2">Nouvelle valeur :</p>
                                        <p
                                            class="text-green-600 font-mono text-xs bg-green-50 p-3 rounded overflow-auto max-h-32">
                                            {{ $log->new_value }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if ($log->ip_address)
                            <p class="text-xs text-gray-500 mt-4 pt-4 border-t border-gray-200">
                                🌐 IP: {{ $log->ip_address }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $logs->links() }}
            </div>
        @else
            <div class="text-center py-12 bg-gray-50 rounded-lg">
                <p class="text-gray-500">Aucune modification enregistrée pour cet employé.</p>
            </div>
        @endif
    </div>

@endsection
