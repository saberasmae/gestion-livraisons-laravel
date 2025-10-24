@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-xl p-4 mt-6">
    <h1 class="text-lg font-semibold mb-3 text-gray-700 text-center">➕ Ajouter un Colier</h1>

    @if ($errors->any())
        <div class="mb-3 bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded text-sm">
            <strong>Erreurs :</strong>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('coliers.store') }}" method="POST" class="space-y-3">
        @csrf

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Titre</label>
                <input type="text" name="titre" placeholder="Titre"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 transition text-sm">
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Numéro</label>
                <input type="text" name="numero" placeholder="Numéro"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 transition text-sm">
            </div>
        </div>

        <div>
            <label class="block text-gray-600 text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="2" placeholder="Description"
                class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 transition text-sm resize-none"></textarea>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Statut</label>
                <select name="statut"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 transition text-sm">
                    <option value="En attente">En attente</option>
                    <option value="En cours">En cours</option>
                    <option value="Livré">Livré</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Adresse de réception</label>
                <input type="text" name="adresse_recept" placeholder="Adresse de réception"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 transition text-sm">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Client</label>
                <select name="id_client"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 transition text-sm">
                    <option value="">-- Choisir un client --</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->nom_complet }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Moyen de Transport</label>
                <select name="id_moyn_transps"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 transition text-sm">
                    <option value="">-- Choisir un moyen --</option>
                    @foreach ($moynTrans as $moyn)
                        <option value="{{ $moyn->id }}">{{ $moyn->matricule }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex justify-center gap-3 mt-4">
            <a href="{{ route('coliers.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-1 rounded shadow text-sm">
                🔙 Retour
            </a>

            <button type="submit"
                class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-1 rounded shadow text-sm">
                 Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
