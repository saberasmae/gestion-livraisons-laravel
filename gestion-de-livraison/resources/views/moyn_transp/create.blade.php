@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-8 max-w-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6"> Ajouter un Moyen de Transport</h1>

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

    <form action="{{ route('moyn_transps.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6 space-y-5">
        @csrf

        <div>
            <label for="matricule" class="block text-sm font-medium text-gray-700">Matricule</label>
            <input type="text" name="matricule" id="matricule" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>

        <div>
    <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
    <select name="type" id="type" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
        <option value="" disabled selected>-- Choisir un type --</option>
        <option value="voiture">Voiture</option>
        <option value="moto">Moto</option>
        <option value="camion">Camion</option>
    </select>
</div>


        <div>
            <label for="id_poid_taraifs" class="block text-sm font-medium text-gray-700">Tarif de poids</label>
            <select name="id_poid_taraifs" id="id_poid_taraifs" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">-- Choisir un tarif de poids --</option>
                @foreach ($poidsTarifs as $tarif)
                    <option value="{{ $tarif->id }}">
                        De {{ $tarif->poids_min }}kg à {{ $tarif->poids_max }}kg - {{ $tarif->ville }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="text-right">
            <button type="submit"  class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
                 Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
