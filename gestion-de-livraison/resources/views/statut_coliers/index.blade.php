@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-8">
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold text-gray-800">Liste des Statuts de Coliers</h1>
        
        <a href="{{ route('stat_coliers.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
         Ajouter un statut
    
        </a>
        
    </div>

    @if ($statuts->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded mb-4">
            Aucun statut enregistré.
        </div>
    @else
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">Colier</th>
                        <th class="px-6 py-3 text-left">Livreur</th>
                        <th class="px-6 py-3 text-left">Statut</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($statuts as $statut)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $statut->colier->numero ?? '---' }}</td>
                            <td class="px-6 py-4">{{ $statut->livraison->user->name ?? '---' }}</td>
                            <td class="px-6 py-4">{{ $statut->statut }}</td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="{{ route('stat_coliers.show', $statut->id) }}" class="text-blue-600 hover:text-blue-800" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                              
                                <a href="{{ route('stat_coliers.edit', $statut->id) }}" class="text-yellow-500 hover:text-yellow-700" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                @can('statut-colier-delete')
                                <form action="{{ route('stat_coliers.destroy', $statut->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce statut ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="mt-6">
    {{ $statuts->withQueryString()->links() }}
</div>

@endsection
