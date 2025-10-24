@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-6">
    <!-- Titre + bouton -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <span class="text-xl"></span> Liste des Colis
        </h2>
        @can('colier-create')
        <a href="{{ route('coliers.create') }}" 
           class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
             Ajouter un colier
        </a>
        @endcan
    </div>

    <!-- Tableau -->
    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Titre</th>
                    <th class="px-4 py-3 text-left">Numéro</th>
                    <th class="px-4 py-3 text-left">Statut</th>
                    <th class="px-4 py-3 text-left">Adresse Réception</th>
                    <th class="px-4 py-3 text-left">Client</th>
                    <th class="px-4 py-3 text-left">Moyen Transport</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($coliers as $colier)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $colier->titre }}</td>
                        <td class="px-4 py-3">{{ $colier->numero }}</td>
                        <td class="px-4 py-3">{{ $colier->statut }}</td>
                        <td class="px-4 py-3">{{ $colier->adresse_recept }}</td>
                        <td class="px-4 py-3">{{ $colier->client->nom_complet ?? '---' }}</td>
                        <td class="px-4 py-3">{{ $colier->moynTransp->matricule ?? '---' }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center items-center space-x-4">
                                <a href="{{ route('coliers.show', $colier->id) }}" 
                                   class="text-blue-600 hover:text-blue-800" title="Voir">
                                    <i class="fas fa-eye fa-lg"></i>
                                </a>
                                @can('colier-edit')
                                <a href="{{ route('coliers.edit', $colier->id) }}" 
                                   class="text-yellow-500 hover:text-yellow-700" title="Modifier">
                                    <i class="fas fa-edit fa-lg"></i>
                                </a>
                                @endcan
                                @can('colier-delete')
                                <form action="{{ route('coliers.destroy', $colier->id) }}" method="POST" 
                                      onsubmit="return confirm('Supprimer ce colier ?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800" title="Supprimer">
                                        <i class="fas fa-trash-alt fa-lg"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-500">
                            Aucun colier trouvé.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $coliers->withQueryString()->links() }}
    </div>
</div>
@endsection
