@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-users text-indigo-500"></i>
            Liste des Utilisateurs
        </h1>
        <a href="{{ route('users.create') }}"
           class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
            <i class="fas fa-user-plus mr-1"></i> Ajouter un utilisateur
        </a>
    </div>

    @if ($users->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded">
            Aucun utilisateur trouvé.
        </div>
    @else
        <div class="overflow-x-auto rounded-lg shadow border border-gray-200 bg-white">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100 sticky top-0">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Utilisateur</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Email</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Téléphone</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">CNI</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Adresse</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Jours de repos</th>
                        <th class="whitespace-nowrap px-3 py-2 text-left font-semibold text-gray-700">Horaire de Travail</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $user->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 truncate max-w-xs">{{ $user->email }}</td>
                            <td class="whitespace-nowrap px-4 py-3 truncate max-w-xs">{{ $user->telephone }}</td>
                            <td class="whitespace-nowrap px-4 py-3 truncate max-w-xs">{{ $user->CNI }}</td>
                            <td class="whitespace-nowrap px-4 py-3 truncate max-w-xs">{{ $user->adresse }}</td>
                            <td class="whitespace-nowrap px-4 py-3 truncate max-w-xs">{{ $user->jour_de_repos }}</td>
                            <td class="whitespace-nowrap px-3 py-2 truncate max-w-xs">{{ $user->horaire_de_travail }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right flex justify-end items-center space-x-3">
                                <a href="{{ route('users.show', $user->id) }}" class="text-blue-600 hover:text-blue-800" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('users.edit', $user->id) }}" class="text-yellow-500 hover:text-yellow-700" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $users->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
