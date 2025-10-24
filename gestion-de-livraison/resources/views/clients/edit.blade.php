@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6"> Modifier le client</h1>

    <form action="{{ route('clients.update', $client->id) }}" method="POST" class="bg-white shadow-md rounded-lg p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
            <input
                name="nom_complet"
                value="{{ $client->nom_complet }}"
                class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
            <input
                name="num_telephone"
                value="{{ $client->num_telephone }}"
                class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input
                name="email"
                type="email"
                value="{{ $client->email }}"
                class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
            <textarea
                name="adresse"
                rows="3"
                class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition resize-none"
            >{{ $client->adresse }}</textarea>
        </div>

          {{-- Bouton de soumission --}}
             <div class="flex justify-between items-center mt-6">
    <!-- Bouton Retour à gauche -->
    <a href="{{ route('clients.index') }}"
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
