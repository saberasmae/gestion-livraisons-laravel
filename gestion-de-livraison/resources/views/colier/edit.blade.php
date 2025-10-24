@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-xl p-5 mt-10">
    <h1 class="text-lg font-semibold mb-3 text-gray-700 text-center">✏️ Modifier le Colis</h1>

    <form action="{{ route('coliers.update', $colier->id) }}" method="POST" class="space-y-3">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-gray-600 text-xs font-medium mb-1">Titre</label>
                <input
                    name="titre"
                    value="{{ $colier->titre }}"
                    required
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm"
                >
            </div>

            <div>
                <label class="block text-gray-600 text-xs font-medium mb-1">Numéro</label>
                <input
                    name="numero"
                    value="{{ $colier->numero }}"
                    required
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm"
                >
            </div>
        </div>

        <div>
            <label class="block text-gray-600 text-xs font-medium mb-1">Description</label>
            <textarea
                name="description"
                rows="2"
                class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm resize-none"
            >{{ $colier->description }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-gray-600 text-xs font-medium mb-1">Statut</label>
                <select
                    name="statut"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm"
                >
                    <option value="En attente" {{ $colier->statut == 'En attente' ? 'selected' : '' }}>En attente</option>
                    <option value="En cours" {{ $colier->statut == 'En cours' ? 'selected' : '' }}>En cours</option>
                    <option value="Livré" {{ $colier->statut == 'Livré' ? 'selected' : '' }}>Livré</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-600 text-xs font-medium mb-1">Adresse de réception</label>
                <input
                    name="adresse_recept"
                    value="{{ $colier->adresse_recept }}"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm"
                >
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-gray-600 text-xs font-medium mb-1">Client</label>
                <select
                    name="id_client"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm"
                >
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" {{ $colier->id_client == $client->id ? 'selected' : '' }}>
                            {{ $client->nom_complet }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-600 text-xs font-medium mb-1">Moyen de Transport</label>
                <select
                    name="id_moyn_transps"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm"
                >
                    @foreach ($moynTrans as $moyn)
                        <option value="{{ $moyn->id }}" {{ $colier->id_moyn_transps == $moyn->id ? 'selected' : '' }}>
                            {{ $moyn->matricule }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex justify-center gap-4 mt-4">
            <a href="{{ route('coliers.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-1 rounded-full shadow text-xs transition">
                🔙 Retour
            </a>

            <button
                type="submit"
                class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-1 rounded-full shadow text-xs transition"
            >
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection
