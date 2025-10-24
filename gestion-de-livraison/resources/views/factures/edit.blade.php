@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-6 mt-8 bg-white shadow-lg rounded-xl">

    <h1 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2"> Modifier la Facture</h1>

    <form action="{{ route('factures.update', $facture->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="date_fact" class="block font-semibold text-gray-700 mb-1">Date :</label>
            <input id="date_fact" name="date_fact" type="date" value="{{ old('date_fact', $facture->date_fact) }}"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div>
            <label for="titre" class="block font-semibold text-gray-700 mb-1">Titre :</label>
            <input id="titre" name="titre" type="text" value="{{ old('titre', $facture->titre) }}"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div>
            <label for="total_ttc" class="block font-semibold text-gray-700 mb-1">Total TTC :</label>
            <input id="total_ttc" name="total_ttc" type="number" step="0.01" value="{{ old('total_ttc', $facture->total_ttc) }}"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div>
            <label for="reference" class="block font-semibold text-gray-700 mb-1">Référence :</label>
            <input id="reference" name="reference" type="text" value="{{ old('reference', $facture->reference) }}"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div>
            <label for="id_colier" class="block font-semibold text-gray-700 mb-1">Colier :</label>
            <select id="id_colier" name="id_colier" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @foreach ($coliers as $colier)
                    <option value="{{ $colier->id }}" {{ (old('id_colier', $facture->id_colier ?? '') == $colier->id) ? 'selected' : '' }}>{{ $colier->client->nom_complet ?? 'Client inconnu' }} (Colier: {{ $colier->numero }})</option>

                @endforeach
            </select>
        </div>



 <div class="flex justify-between items-center mt-6">
    <!-- Bouton Retour à gauche -->
    <a href="{{ route('factures.index') }}"
       class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-full shadow transition">
        🔙 Retour à la liste
    </a>

    <!-- Bouton Mettre à jour à droite -->
    <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
                Mettre à jour
            </button>
</div>

        
        
        
    </form>
</div>
@endsection
