@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-2xl p-6">
    <h1 class="text-2xl font-bold text-purple-700 mb-6">
        Mon Profil
    </h1>

    <div class="space-y-4 text-gray-700">
        <div><span class="font-semibold text-gray-900">Nom :</span> {{ $user->name }}</div>
        <div><span class="font-semibold text-gray-900">Email :</span> {{ $user->email }}</div>
        <div><span class="font-semibold text-gray-900">Téléphone :</span> {{ $user->telephone ?? 'Non renseigné' }}</div>
        <div><span class="font-semibold text-gray-900">CNI :</span> {{ $user->CNI ?? 'Non renseigné' }}</div>
        <div><span class="font-semibold text-gray-900">Adresse :</span> {{ $user->adresse ?? 'Non renseignée' }}</div>
        <div><span class="font-semibold text-gray-900">Jour de repos :</span> {{ $user->jour_de_repos ?? 'Non défini' }}</div>
        <div><span class="font-semibold text-gray-900">Horaire de travail :</span> {{ $user->horaire_de_travail ?? 'Non défini' }}</div>
    </div>

    <div class="mt-6 flex gap-4">
        <a href="{{ route('profile.edit') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">Modifier le profil</a>
        <a href="{{ route('dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">Retour</a>
    </div>
</div>
@endsection
