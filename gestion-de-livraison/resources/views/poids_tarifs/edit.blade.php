@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white shadow-md rounded-lg p-4">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
        Modifier le Tarif de Poids
    </h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <strong> Erreurs de validation :</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

  <form action="{{ route('poids_tarifs.update', $poidsTarif->id) }}" method="POST">



    @csrf
    @method('PUT')


        <div>
            <label class="block text-gray-700 font-semibold">Poids Min (kg)</label>
            <input type="number" name="poids_min" value="{{ old('poids_min', $poidsTarif->poids_min) }}"
                   class="w-full mt-1 p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" required>
        </div>

        <div>
            <label class="block text-gray-700 font-semibold">Poids Max (kg)</label>
            <input type="number" name="poids_max" value="{{ old('poids_max', $poidsTarif->poids_max) }}"
                   class="w-full mt-1 p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" required>
        </div>

        <div>
            <label class="block text-gray-700 font-semibold">Prix (DH)</label>
            <input type="number" name="prix" value="{{ old('prix', $poidsTarif->prix) }}"
                   class="w-full mt-1 p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" required>
        </div>

        <div>
            <label class="block text-gray-700 font-semibold">Ville</label>
            <input type="text" name="ville" value="{{ old('ville', $poidsTarif->ville) }}"
                   class="w-full mt-1 p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" maxlength="255" required>
        </div>


  <div class="flex justify-between items-center mt-6">
    <!-- Bouton Retour à gauche -->
    <a href="{{ route('poids_tarifs.index') }}"
       class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-full shadow transition">
        🔙 Retour à la liste
    </a>

    <!-- Bouton Mettre à jour à droite -->
    <button type="submit"  class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
                
            Mettre à jour
            </button>
</div>
         
       
    </form>
</div>
@endsection
