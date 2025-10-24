@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6"> Détails du Tarif de Poids</h1>

    <div class="bg-white shadow-md rounded-lg p-6 space-y-4 text-gray-700">
        <p><strong class="text-gray-900">Poids Min :</strong> {{ $poidsTarif->poids_min }} kg</p>
        <p><strong class="text-gray-900">Poids Max :</strong> {{ $poidsTarif->poids_max }} kg</p>
        <p><strong class="text-gray-900">Prix :</strong> {{ $poidsTarif->prix }} DH</p>
        <p><strong class="text-gray-900">Ville :</strong> {{ $poidsTarif->ville }}</p>
    </div>

    <div class="mt-6 flex justify-end">
        <a href="{{ route('poids_tarifs.index') }}"
            class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
               
            🔙 Retour à la liste
        </a>
    </div>
</div>
@endsection
