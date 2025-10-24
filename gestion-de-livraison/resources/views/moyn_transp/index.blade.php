@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800"> Liste des Moyens de Transport</h1>
          @can('moyn-transp-create')
        <a href="{{ route('moyn_transps.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
          Ajouter un moyen de transport
        </a>
        @endcan
    </div>

    @if ($moynTrans->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded mb-4">
            Aucun moyen de transport trouvé.
        </div>
    @else
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">Matricule</th>
                        <th class="px-6 py-3 text-left">Type</th>
                        <th class="px-6 py-3 text-left">Ville Tarif</th>
                        <th class="px-6 py-3 text-left">Numéros Coliers</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($moynTrans as $moyn)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $moyn->matricule }}</td>
                            <td class="px-6 py-4">{{ $moyn->type }}</td>
                            <td class="px-6 py-4">{{ $moyn->poidsTarif->ville ?? '---' }}</td>
                            <td class="px-6 py-4">
                                Nombre coliers : <strong>{{ $moyn->coliers->count() }}</strong><br>
                                @if ($moyn->coliers->isNotEmpty())
                                    {{ $moyn->coliers->pluck('numero')->join(', ') }}
                                @else
                                    <span class="text-gray-400 italic">Aucun</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="{{ route('moyn_transps.show', $moyn->id) }}" class="text-blue-600 hover:text-blue-800" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('moyn-transp-edit')
                                <a href="{{ route('moyn_transps.edit', $moyn->id) }}" class="text-yellow-500 hover:text-yellow-700" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan
                                 @can('moyn-transp-delete')
                                <form action="{{ route('moyn_transps.destroy', $moyn->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce moyen ?')">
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
    {{ $moynTrans->withQueryString()->links() }}
</div>

@endsection
