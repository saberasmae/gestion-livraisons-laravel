@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 mt-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800"> Liste des Factures</h1>
        <a href="{{ route('factures.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
            Ajouter une facture 
        </a>
    </div>

    @if ($factures->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded mb-4">
            Aucune facture enregistrée.
        </div>
    @else
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">Date</th>
                        <th class="px-6 py-3 text-left">Titre</th>
                        <th class="px-6 py-3 text-left">Total TTC</th>
                        <th class="px-6 py-3 text-left">Référence</th>
                        <th class="px-6 py-3 text-left">Client</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($factures as $facture)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $facture->date_fact }}</td>
                            <td class="px-6 py-4">{{ $facture->titre }}</td>
                            <td class="px-6 py-4">{{ $facture->total_ttc }} DH</td>
                            <td class="px-6 py-4">{{ $facture->reference }}</td>
                            <td class="px-6 py-4">{{ $facture->colier->client->nom_complet ?? '---' }}</td>

                            <td class="px-6 py-4 text-center flex justify-center items-center gap-2">
                                <!-- Voir -->
                                <a href="{{ route('factures.show', $facture->id) }}" 
                                   class="p-2 text-blue-600 rounded-lg hover:bg-blue-100 transition duration-200" 
                                   title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- Modifier -->
                                <a href="{{ route('factures.edit', $facture->id) }}" 
                                   class="p-2 text-yellow-500 rounded-lg hover:bg-yellow-100 transition duration-200" 
                                   title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Supprimer -->
                                <form action="{{ route('factures.destroy', $facture->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette facture ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="p-2 text-red-600 rounded-lg hover:bg-red-100 transition duration-200" 
                                        title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>

                                <!-- Télécharger PDF -->
                                <a href="{{ route('factures.pdf', $facture->id) }}" target="_blank" 
                                   class="p-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition duration-200" 
                                   title="Télécharger PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="mt-6">
    {{ $factures->withQueryString()->links() }}
</div>
@endsection
