@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('pools.show', $pool) }}" class="text-blue-600 hover:text-blue-800">← Retour</a>
            <h1 class="text-3xl font-bold text-gray-900 mt-2">Éditer le pool: {{ $pool->nom }}</h1>
        </div>

        <form action="{{ route('pools.update', $pool) }}" method="POST" class="bg-white rounded-lg shadow p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">Nom du pool *</label>
                    <input type="text" id="nom" name="nom" required value="{{ old('nom', $pool->nom) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('nom')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Slug *</label>
                    <input type="text" id="slug" name="slug" required value="{{ old('slug', $pool->slug) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('slug')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('description', $pool->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-2">Pool parent</label>
                    <select id="parent_id" name="parent_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Aucun (pool racine) --</option>
                        @foreach ($pools as $p)
                            <option value="{{ $p->id }}"
                                {{ old('parent_id', $pool->parent_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="niveau" class="block text-sm font-medium text-gray-700 mb-2">Niveau *</label>
                    <select id="niveau" name="niveau" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="0" {{ old('niveau', $pool->niveau) == '0' ? 'selected' : '' }}>0 - Global (All)
                        </option>
                        <option value="1" {{ old('niveau', $pool->niveau) == '1' ? 'selected' : '' }}>1 - Service
                        </option>
                        <option value="2" {{ old('niveau', $pool->niveau) == '2' ? 'selected' : '' }}>2 - Sous-service
                        </option>
                        <option value="3" {{ old('niveau', $pool->niveau) == '3' ? 'selected' : '' }}>3 - Section/Team
                        </option>
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label for="responsable_id" class="block text-sm font-medium text-gray-700 mb-2">Responsable du pool</label>
                <select id="responsable_id" name="responsable_id"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Aucun --</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->id }}"
                            {{ old('responsable_id', $pool->responsable_id) == $emp->id ? 'selected' : '' }}>
                            {{ $emp->full_name }} ({{ $emp->role_label }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Mettre à jour
                </button>
                <a href="{{ route('pools.show', $pool) }}"
                    class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Annuler
                </a>
            </div>
        </form>
    </div>
@endsection
