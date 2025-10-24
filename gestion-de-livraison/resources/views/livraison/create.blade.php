@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto px-4 mt-10">
    <h1 class="text-2xl font-bold text-gray-800 mb-6"> Ajouter une Livraison</h1>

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

    <form action="{{ route('livraisons.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-5">
        @csrf

        <div>
            <label for="id_user" class="block text-sm font-medium text-gray-700 mb-1">Livreur</label>
            <select name="id_user" id="id_user"
                class="w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">-- Choisir un livreur --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="id_moyn_transps" class="block text-sm font-medium text-gray-700 mb-1">Moyen de transport</label>
            <select name="id_moyn_transps" id="id_moyn_transps"
                class="w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">-- Choisir un moyen de transport --</option>
                @foreach ($moynTrans as $moyn)
                    <option value="{{ $moyn->id }}">{{ $moyn->matricule }}</option>
                @endforeach
            </select>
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
