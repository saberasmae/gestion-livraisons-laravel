@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-6 mt-8 bg-white shadow-lg rounded-xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2"> Détails de la Livraison</h1>

    <div class="space-y-4 text-gray-700">
        <div class="flex items-center">
            <span class="w-48 font-semibold text-gray-600">Livreur :</span>
            <span>{{ $livraison->user->name ?? '---' }}</span>
        </div>

        <div class="flex items-center">
            <span class="w-48 font-semibold text-gray-600"> Moyen de Transport :</span>
            <span>{{ $livraison->moyn_transp->matricule ?? '---' }}</span>
        </div>
    </div>

     <div class="mt-6 flex justify-end">
        <a href="{{ route('livraisons.index') }}" class="inline-block bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
            🔙 Retour à la liste
        </a>
    
    </div>
   
</div>
@endsection
