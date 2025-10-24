@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800"> Liste des Livraisons</h1>
        @can('livraison-create')
        <a href="{{ route('livraisons.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
            Ajouter une livraison
        </a>
        @endcan
    </div>

    @if ($livraisons->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded mb-4">
            Aucune livraison trouvée.
        </div>
    @else
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">Livreur</th>
                        <th class="px-6 py-3 text-left">Moyen de Transport</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($livraisons as $livraison)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $livraison->user->name ?? '---' }}</td>
                            <td class="px-6 py-4">{{ $livraison->moyn_transp->matricule ?? '---' }}</td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="{{ route('livraisons.show', $livraison->id) }}" class="text-blue-600 hover:text-blue-800" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('livraison-edit')
                                <a href="{{ route('livraisons.edit', $livraison->id) }}" class="text-yellow-500 hover:text-yellow-700" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan
                                @can('livraison-delete')
                                <form action="{{ route('livraisons.destroy', $livraison->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette livraison ?')">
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
    {{ $livraisons->withQueryString()->links() }}
</div>

@endsection
