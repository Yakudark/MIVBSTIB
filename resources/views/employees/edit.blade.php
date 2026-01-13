@extends('layouts.app')

@section('content')

    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-2xl p-8">

        <h1 class="text-2xl font-bold mb-6">Modifier un salarié</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data" action="{{ route('employees.update', $employee) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold mb-1">Nom</label>
                <input type="text" name="nom" value="{{ old('nom', $employee->nom) }}"
                    class="w-full p-2 border rounded">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Prénom</label>
                <input type="text" name="prenom" value="{{ old('prenom', $employee->prenom) }}"
                    class="w-full p-2 border rounded">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Matricule</label>
                <input type="text" name="matricule" value="{{ old('matricule', $employee->matricule) }}"
                    class="w-full p-2 border rounded">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Service</label>
                <select name="service" class="w-full p-2 border rounded">
                    <option value="IT" {{ $employee->service == 'IT' ? 'selected' : '' }}>IT</option>
                    <option value="RH" {{ $employee->service == 'RH' ? 'selected' : '' }}>RH</option>
                    <option value="Finance" {{ $employee->service == 'Finance' ? 'selected' : '' }}>Finance</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Rôle</label>
                <select name="role" class="w-full p-2 border rounded">
                    <option value="Manager" {{ $employee->role == 'Manager' ? 'selected' : '' }}>Manager</option>
                    <option value="Employé" {{ $employee->role == 'Employé' ? 'selected' : '' }}>Employé</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-1">Langue</label>
                <select name="langue" class="w-full p-2 border rounded">
                    <option value="fr" {{ $employee->langue == 'fr' ? 'selected' : '' }}>Français</option>
                    <option value="nl" {{ $employee->langue == 'nl' ? 'selected' : '' }}>Néerlandais</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-1">Photo</label>

                @if ($employee->photo)
                    <img src="{{ asset('storage/' . $employee->photo) }}" class="w-20 h-20 rounded-full mb-2">
                @endif

                <input type="file" name="photo" class="w-full p-2 border rounded">
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Mettre à jour
            </button>

        </form>

    </div>

@endsection
