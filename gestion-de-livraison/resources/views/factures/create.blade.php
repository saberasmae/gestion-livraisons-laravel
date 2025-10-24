@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-8 max-w-xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6"> Ajouter une Facture</h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <strong>Erreurs :</strong>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('factures.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6 space-y-5">
        @csrf

        <div>
            <label for="date_fact" class="block text-sm font-medium text-gray-700">Date de Facture</label>
            <input type="date" name="date_fact" id="date_fact"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="titre" class="block text-sm font-medium text-gray-700">Titre</label>
            <input type="text" name="titre" id="titre" placeholder="Ex: Facture n°123"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="total_ttc" class="block text-sm font-medium text-gray-700">Total TTC (DH)</label>
            <input type="number" step="0.01" name="total_ttc" id="total_ttc" placeholder="Ex: 200.00"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="reference" class="block text-sm font-medium text-gray-700">Référence</label>
            <input type="text" name="reference" id="reference" placeholder="Référence de facture"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="id_colier" class="block text-sm font-medium text-gray-700">Colient associé</label>
            <select name="id_colier" id="id_colier"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">-- Choisir un colient --</option>
                @foreach ($coliers as $colier)
                    <option value="{{ $colier->id }}" {{ (old('id_colier', $facture->id_colier ?? '') == $colier->id) ? 'selected' : '' }}>
    {{ $colier->client->nom_complet ?? 'Client inconnu' }} (Colier: {{ $colier->numero }})
</option>

                @endforeach
            </select>
        </div>

        <div class="text-right">
            <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                💾 Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
