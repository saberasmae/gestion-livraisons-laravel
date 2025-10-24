@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto bg-white shadow-md rounded-lg p-6 mt-10">
        <h1 class="text-2xl font-semibold text-gray-700 mb-6"> Détails du Colier</h1>

        <div class="space-y-4 text-gray-800">
            <p><span class="font-semibold">Titre :</span> {{ $colier->titre }}</p>
            <p><span class="font-semibold">Numéro :</span> {{ $colier->numero }}</p>
            <p><span class="font-semibold">Description :</span> {{ $colier->description }}</p>
            <p><span class="font-semibold">Statut :</span> {{ $colier->statut }}</p>
            <p><span class="font-semibold">Adresse réception :</span> {{ $colier->adresse_recept }}</p>
            <p><span class="font-semibold">Client :</span> {{ $colier->client->nom_complet ?? '---' }}</p>
            <p><span class="font-semibold">Moyen de Transport :</span> {{ $colier->moynTransp->matricule ?? '---' }}</p>
        </div>
<div class="mt-6 flex justify-end">
        <a href="{{ route('coliers.index') }}"
           class="inline-block bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
            🔙 Retour à la liste
        </a>
    
    </div>
@endsection
