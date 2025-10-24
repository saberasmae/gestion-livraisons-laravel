@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white shadow-md rounded-lg p-6">
    <h1 class="text-3xl font-semibold mb-6 text-gray-800 border-b pb-2"> Détail du Statut</h1>

    <div class="space-y-4 text-gray-700 text-lg">
        <p><span class="font-semibold text-gray-900">Colier :</span> {{ $statuts->colier->numero ?? '---' }}</p>
        <p><span class="font-semibold text-gray-900">Livraison :</span> {{ $statuts->livraison->user->name ?? '---' }}</p>
        <p><span class="font-semibold text-gray-900">Statut :</span> {{ $statuts->statut }}</p>
    </div>

<div class="mt-6 flex justify-end">
        <a href="{{ route('stat_coliers.index') }}"
            class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
               
            🔙 Retour à la liste
        </a>
    </div>

   

</div>
@endsection
