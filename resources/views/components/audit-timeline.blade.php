<!-- Composant Timeline Audit -->
<div class="mt-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Historique des modifications</h3>

    @if ($auditLogs->count() > 0)
        <div class="relative">
            <!-- Ligne verticale -->
            <div class="absolute left-3 top-0 bottom-0 w-0.5 bg-gray-200"></div>

            <!-- Événements -->
            <div class="space-y-4">
                @foreach ($auditLogs as $log)
                    <div class="relative pl-10">
                        <!-- Point de la timeline -->
                        <div
                            class="absolute left-0 top-1 w-7 h-7 bg-white border-4 border-blue-500 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 3.062v6.018a1 1 0 01-.9.995l-.464.046a1 1 0 00-.997 1.033V19a2 2 0 01-2 2h-10a2 2 0 01-2-2v-1.298a1 1 0 00-.997-1.033L.633 17.07a1 1 0 01-.9-.995v-5.455a3.066 3.066 0 012.812-3.062zM9 13a1 1 0 100-2 1 1 0 000 2z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>

                        <!-- Contenu -->
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <p class="font-semibold text-gray-900">
                                        {{ $log->getActionFrLabel() }}
                                        @if ($log->field_name)
                                            <span class="text-sm text-gray-600">- {{ $log->field_name }}</span>
                                        @endif
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        par {{ $log->user?->name ?? 'Système' }}
                                    </p>
                                </div>
                                <span class="text-xs text-gray-500">
                                    {{ $log->created_at->diffForHumans() }}
                                </span>
                            </div>

                            @if ($log->old_value || $log->new_value)
                                <div class="grid grid-cols-2 gap-4 mt-3 text-sm">
                                    @if ($log->old_value)
                                        <div>
                                            <p class="text-gray-600 font-medium">Avant :</p>
                                            <p class="text-red-600 font-mono text-xs bg-red-50 p-2 rounded mt-1">
                                                {{ $log->old_value }}
                                            </p>
                                        </div>
                                    @endif
                                    @if ($log->new_value)
                                        <div>
                                            <p class="text-gray-600 font-medium">Après :</p>
                                            <p class="text-green-600 font-mono text-xs bg-green-50 p-2 rounded mt-1">
                                                {{ $log->new_value }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if ($log->ip_address)
                                <p class="text-xs text-gray-500 mt-2">IP: {{ $log->ip_address }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="text-center py-8 text-gray-500">
            <p>Aucune modification enregistrée pour le moment.</p>
        </div>
    @endif
</div>
