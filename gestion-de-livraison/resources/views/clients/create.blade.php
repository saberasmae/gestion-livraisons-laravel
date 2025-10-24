@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white rounded-2xl shadow-lg p-6">
    <!-- Titre -->
    <h2 class="text-2xl font-bold text-gray-800 flex items-center mb-6">
        <i class="fas fa-user-plus text-purple-600 mr-3"></i>
        Ajouter un client
    </h2>

    <!-- Affichage des erreurs -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <strong class="font-semibold">Oups !</strong> Veuillez corriger les erreurs suivantes :
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulaire -->
    <form action="{{ route('clients.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Nom complet -->
        <div>
            <label for="nom_complet" class="block text-gray-700 font-medium mb-1 text-sm">
                Nom complet
            </label>
            <input type="text" name="nom_complet" id="nom_complet" value="{{ old('nom_complet') }}"
                class="w-full px-3 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent shadow-sm text-sm"
                required>
        </div>

        <!-- Téléphone -->
        <div>
            <label for="num_telephone" class="block text-gray-700 font-medium mb-1 text-sm">
                Téléphone
            </label>
            <input type="text" name="num_telephone" id="num_telephone" value="{{ old('num_telephone') }}"
                class="w-full px-3 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent shadow-sm text-sm"
                required>
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-gray-700 font-medium mb-1 text-sm">
                Email
            </label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                class="w-full px-3 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent shadow-sm text-sm"
                required>
        </div>

        <!-- Adresse -->
        <div>
            <label for="adresse" class="block text-gray-700 font-medium mb-1 text-sm">
                Adresse
            </label>
            <textarea name="adresse" id="adresse" rows="3"
                class="w-full px-3 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent shadow-sm text-sm"
                required>{{ old('adresse') }}</textarea>
        </div>

        <!-- Bouton -->
        <div class="flex justify-end">
            <button type="submit"
                class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-xl shadow-md transition duration-200 flex items-center gap-2 text-sm">
                <i class="fas fa-save"></i> Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
