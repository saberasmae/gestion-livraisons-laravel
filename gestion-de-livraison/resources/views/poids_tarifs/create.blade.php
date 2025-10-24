@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-8 max-w-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6"> Ajouter un Tarif de Poids</h1>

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

    <form action="{{ route('poids_tarifs.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6 space-y-5">
        @csrf

        <div>
            <label for="poids_min" class="block text-sm font-medium text-gray-700">Poids minimum (kg)</label>
            <input name="poids_min" type="number" step="0.01" id="poids_min" placeholder="Ex: 0.5"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="poids_max" class="block text-sm font-medium text-gray-700">Poids maximum (kg)</label>
            <input name="poids_max" type="number" step="0.01" id="poids_max" placeholder="Ex: 5"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="prix" class="block text-sm font-medium text-gray-700">Prix (DH)</label>
            <input name="prix" type="number" step="0.01" id="prix" placeholder="Ex: 25.00"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="ville" class="block text-sm font-medium text-gray-700">Ville</label>
            <input name="ville" id="ville" placeholder="Ex: Casablanca"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="text-right">
            <button type="submit"
                class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
             Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
