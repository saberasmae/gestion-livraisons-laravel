@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6 mt-8 bg-white shadow-lg rounded-xl">

    <h1 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2"> Détails de la Facture</h1>

    <div class="space-y-4 text-gray-700">
        <div class="flex items-center">
            <span class="w-48 font-semibold text-gray-600"> Date :</span>
            <span>{{ $facture->date_fact }}</span>
        </div>

        <div class="flex items-center">
            <span class="w-48 font-semibold text-gray-600"> Titre :</span>
            <span>{{ $facture->titre }}</span>
        </div>
       <div class="flex items-center">
            <span class="w-48 font-semibold text-gray-600"> Total TTC :</span>
            <span>{{ $facture->total_ttc }}</span>
        </div>

        <div class="flex items-center">
            <span class="w-48 font-semibold text-gray-600"> Référence :</span>
            <span>{{ $facture->reference }}</span>
        </div>

        <div class="flex items-center">
            <span class="w-48 font-semibold text-gray-600"> Colient :</span>
            <span>{{ $facture->colier->client->nom_complet ?? '---' }}</span>
        </div>
    </div>

    <div class="mt-6 flex justify-between">
        <a href="{{ route('factures.index') }}" class="inline-block bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
             Retour à la liste
        </a>

        <a href="{{ route('factures.pdf', $facture->id) }}" target="_blank" class="inline-block bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
            Télécharger la facture (PDF)
        </a>
    </div>
   
</div>
@endsection
