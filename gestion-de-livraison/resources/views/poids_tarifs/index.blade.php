@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800"> Liste des Tarifs par Poids</h1>
        @can('poids-tarif-create')
        <a href="{{ route('poids_tarifs.create') }}"  class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
             Ajouter un tarif
        </a>
        @endcan
    </div>

    @if ($poidsTarifs->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded mb-4">
            Aucun tarif trouvé.
        </div>
    @else
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">Poids Min</th>
                        <th class="px-6 py-3 text-left">Poids Max</th>
                        <th class="px-6 py-3 text-left">Prix</th>
                        <th class="px-6 py-3 text-left">Ville</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($poidsTarifs as $tarif)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $tarif->poids_min }} kg</td>
                            <td class="px-6 py-4">{{ $tarif->poids_max }} kg</td>
                            <td class="px-6 py-4">{{ $tarif->prix }} DH</td>
                            <td class="px-6 py-4">{{ $tarif->ville }}</td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="{{ route('poids_tarifs.show', $tarif->id) }}" class="text-blue-600 hover:text-blue-800" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('poids-tarif-edit')
                                <a href="{{ route('poids_tarifs.edit', $tarif->id) }}" class="text-yellow-500 hover:text-yellow-700" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan
                                @can('poids-tarif-delete')
                                <form action="{{ route('poids_tarifs.destroy', $tarif->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce tarif ?')">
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
    {{ $poidsTarifs->withQueryString()->links() }}
</div>

@endsection
