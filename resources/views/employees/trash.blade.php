@extends('layouts.app')

@section('content')

<div class="flex items-center justify-between mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Corbeille</h1>

    <a href="{{ route('employees.index') }}"
       class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-gray-700 font-medium transition">
        ← Retour à la liste
    </a>
</div>

<div class="bg-white shadow-xl rounded-xl overflow-hidden">

    <table class="w-full">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="p-4 text-left">Nom</th>
                <th class="p-4 text-left">Prénom</th>
                <th class="p-4 text-left">Service</th>
                <th class="p-4 text-left">Rôle</th>
                <th class="p-4 text-left">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($employees as $employee)
                <tr class="border-b hover:bg-gray-50 transition">

                    <td class="p-4 font-semibold text-gray-800">{{ $employee->nom }}</td>
                    <td class="p-4 text-gray-700">{{ $employee->prenom }}</td>
                    <td class="p-4 text-gray-600">{{ $employee->service }}</td>
                    <td class="p-4 text-gray-600">{{ $employee->role }}</td>

                    <td class="p-4 flex gap-4">

                        <!-- Restaurer -->
                        <form action="{{ route('employees.restore', $employee->id) }}" method="POST">
                            @csrf
                            <button class="text-blue-600 hover:text-blue-800 font-medium cursor-pointer">
                                Restaurer
                            </button>
                        </form>

                        <!-- Supprimer définitivement -->
                        <form action="{{ route('employees.forceDelete', $employee->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:text-red-800 font-medium cursor-pointer">
                                Supprimer définitivement
                            </button>
                        </form>

                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        La corbeille est vide.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
