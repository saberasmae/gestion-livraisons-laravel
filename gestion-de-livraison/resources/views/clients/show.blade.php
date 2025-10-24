@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <span class="text-xl"></span>
        Détails du client
    </h1>

    <div class="bg-white shadow-md rounded-lg p-6 space-y-4 text-gray-700">
        <p><strong class="text-gray-900">Nom :</strong> {{ $client->nom_complet }}</p>
        <p><strong class="text-gray-900">Téléphone :</strong> {{ $client->num_telephone }}</p>
        <p><strong class="text-gray-900">Email :</strong> {{ $client->email }}</p>
        <p><strong class="text-gray-900">Adresse :</strong> {{ $client->adresse }}</p>
    </div>

    <div class="mt-6 flex justify-end">
        <a href="{{ route('clients.index') }}"
           class="inline-block bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
            🔙 Retour à la liste
        </a>
    </div>
</div>
@endsection
