@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 mt-8 max-w-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6"> Ajouter un Statut</h1>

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

    <form action="{{ route('stat_coliers.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6 space-y-5">
        @csrf

        <!-- Sélecteur Colier -->
        <div>
            <label for="id_colier" class="block text-sm font-medium text-gray-700">Colier</label>
            <select name="id_colier" id="id_colier" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">-- Choisir un colier --</option>
                @foreach ($coliers as $colier)
                    <option value="{{ $colier->id }}">{{ $colier->numero }}</option>
                @endforeach
            </select>
        </div>

        <!-- Sélecteur Livraison -->
        <div>
            <label for="id_livraison" class="block text-sm font-medium text-gray-700">Livraison</label>
            <select name="id_livraison" id="id_livraison" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">-- Choisir une livraison --</option>
                @foreach ($livraisons as $livraison)
                    <option value="{{ $livraison->id }}">{{ $livraison->user->name ?? 'Livreur inconnu' }}</option>
                @endforeach
            </select>
        </div>

        <!-- Input Statut -->
        <div>
            <label class="block text-gray-600 font-medium mb-1">Statut</label>
            <select
                name="statut"
                class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition"
            >
                <option value="En attente" {{ $colier->statut == 'En attente' ? 'selected' : '' }}>En attente</option>
                <option value="En cours" {{ $colier->statut == 'En cours' ? 'selected' : '' }}>En cours</option>
                <option value="Livré" {{ $colier->statut == 'Livré' ? 'selected' : '' }}>Livré</option>
            </select>
        </div>

        <div class="text-right">
            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
