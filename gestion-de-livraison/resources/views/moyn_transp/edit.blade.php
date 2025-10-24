@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto bg-white shadow-md rounded-lg p-6 mt-10">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center"> Modifier Moyen de Transport</h1>

        <form action="{{ route('moyn_transps.update', $moynTransp) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Matricule --}}
            <div>
                <label for="matricule" class="block text-sm font-medium text-gray-700">Matricule</label>
                <input type="text" name="matricule" id="matricule" 
                       value="{{ old('matricule', $moynTransp->matricule) }}"
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-4 py-2 focus:ring-blue-500 focus:border-blue-500"
                       required>
            </div>

            {{-- Type --}}
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                <input type="text" name="type" id="type" 
                       value="{{ old('type', $moynTransp->type) }}"
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-4 py-2 focus:ring-blue-500 focus:border-blue-500"
                       required>
            </div>

            {{-- Tarif Poids --}}
            <div>
                <label for="id_poid_taraifs" class="block text-sm font-medium text-gray-700">Tarif Poids</label>
                <select name="id_poid_taraifs" id="id_poid_taraifs" 
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-4 py-2 focus:ring-blue-500 focus:border-blue-500"
                        required>
                    @foreach ($poidsTarifs as $tarif)
                        <option value="{{ $tarif->id }}" {{ (old('id_poid_taraifs', $moynTransp->id_poid_taraifs) == $tarif->id) ? 'selected' : '' }}>
                            De {{ $tarif->poids_min }}kg à {{ $tarif->poids_max }}kg – {{ $tarif->ville }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Bouton de soumission --}}
             <div class="flex justify-between items-center mt-6">
    <!-- Bouton Retour à gauche -->
    <a href="{{ route('moyn_transps.index') }}"
       class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-full shadow transition">
        🔙 Retour à la liste
    </a>

    <!-- Bouton Mettre à jour à droite -->
   <button type="submit"
                        class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
                Mettre à jour
                </button>
</div>
           
        </form>
    </div>
@endsection
