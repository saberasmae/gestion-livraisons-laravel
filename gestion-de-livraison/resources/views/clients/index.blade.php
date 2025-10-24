@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-10 max-w-6xl">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
             Liste des Clients
        </h1>

        @can('client-create')
        <a href="{{ route('clients.create') }}" class="bg-purple-600 text-white px-5 py-2 rounded-lg hover:bg-purple-700 transition shadow">
            Ajouter un client
        </a>
        @endcan
    </div>

    @if ($clients->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded mb-6 shadow">
            Aucun client trouvé.
        </div>
    @else
        <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100 text-gray-600 uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left">Nom complet</th>
                        <th class="px-4 py-3 text-left">Téléphone</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Adresse</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($clients as $client)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $client->nom_complet }}</td>
                            <td class="px-4 py-3">{{ $client->num_telephone }}</td>
                            <td class="px-4 py-3">{{ $client->email }}</td>
                            <td class="px-4 py-3">{{ $client->adresse }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center items-center space-x-4">
                                    <a href="{{ route('clients.show', $client->id) }}" class="text-blue-600 hover:text-blue-800" title="Voir">
                                        <i class="fas fa-eye fa-lg"></i>
                                    </a>
                                    @can('client-edit')
                                    <a href="{{ route('clients.edit', $client->id) }}" class="text-yellow-500 hover:text-yellow-700" title="Modifier">
                                        <i class="fas fa-edit fa-lg"></i>
                                    </a>
                                    @endcan
                                    @can('client-delete')
                                    <form action="{{ route('clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?')" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                                            <i class="fas fa-trash-alt fa-lg"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="mt-6">
        {{ $clients->withQueryString()->links() }}
    </div>
</div>
@endsection
