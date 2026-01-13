@extends('layouts.app')

@section('content')


    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-2xl p-8">

        <h1 class="text-3xl font-bold mb-6 text-gray-800">Ajouter un salarié</h1>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('employees.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block font-semibold mb-1">Nom</label>
                    <input type="text" name="nom" class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                        required>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Prénom</label>
                    <input type="text" name="prenom" class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                        required>
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1">Matricule</label>
                <input type="text" name="matricule" class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                    required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Service</label>
                <input type="text" name="service" class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                    required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Rôle</label>
                    <select name="role" class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200" required>
                        <option value="salarié">Salarié</option>
                        <option value="pm">PM</option>
                        <option value="em">EM</option>
                        <option value="dm">DM</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Langue</label>
                    <select name="langue" class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200" required>
                        <option value="FR">Français</option>
                        <option value="NL">Néerlandais</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Photo</label>
                    <input type="file" name="photo" class="w-full p-2 border rounded">
                </div>
            </div>

            <button class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-700 transition">
                Ajouter le salarié
            </button>
        </form>

    </div>

@endsection
