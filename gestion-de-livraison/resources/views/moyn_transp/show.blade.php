@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-2xl p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        
        Détails du Moyen de Transport
    </h1>

    <div class="space-y-4 text-gray-700">
        <div>
            <span class="font-semibold text-gray-900"> Matricule :</span>
            {{ $moynTransp->matricule }}
        </div>


        <div>
            <span class="font-semibold text-gray-900"> Type :</span>
            {{ $moynTransp->type }}
        </div>
      <div>
              <span class="font-semibold text-gray-900"> Numéros Coliers :</span>
            {{ $moynTransp->coliers->pluck('numero')->join(', ') ?: 'Aucun colier lié' }}
     </div>

        <div>
            <span class="font-semibold text-gray-900"> Tarif de Poids :</span>
            @if ($moynTransp->poidsTarif)
                {{ $moynTransp->poidsTarif->ville }} 
                ({{ $moynTransp->poidsTarif->poids_min }} kg - 
                 {{ $moynTransp->poidsTarif->poids_max }} kg)
            @else
                <span class="text-red-500">Non défini</span>
            @endif
        </div>
    </div>

    <div class="mt-6 flex justify-end">
        <a href="{{ route('moyn_transps.index') }}" class="inline-block bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
            🔙 Retour à la liste
        </a>
    
    </div>
    
</div>
@endsection
