@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-10 px-4">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Gestion des Rôles</h2>
        @can('role-create')
            <a href="{{ route('roles.create') }}"
               class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition text-sm font-semibold">
                ➕ Créer un rôle
            </a>
        @endcan
    </div>

    <!-- Success message -->
    @if ($message = Session::get('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded relative">
            {{ $message }}
            <button class="absolute top-2 right-3 text-lg font-bold leading-none text-green-800" onclick="this.parentElement.style.display='none';">×</button>
        </div>
    @endif

    <!-- Table -->
    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100 text-gray-600 text-sm uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Nom</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                @foreach ($roles as $role)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">{{ $role->name }}</td>
                       <td class="px-6 py-4 space-x-2">
    <a href="{{ route('roles.show', $role->id) }}"
       class="inline-block bg-gray-600 text-white px-3 py-1 rounded hover:bg-gray-700 transition text-xs">
         Voir
    </a>

    @can('role-edit')
        <a href="{{ route('roles.edit', $role->id) }}"
           class="inline-block bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 transition text-xs">
             Modifier
        </a>
    @endcan

    @can('role-delete')
        <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="inline-block"
              onsubmit="return confirm('Supprimer ce rôle ?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="bg-rose-600 text-white px-3 py-1 rounded hover:bg-rose-700 transition text-xs">
                 Supprimer
            </button>
        </form>
    @endcan
</td>
                 </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $roles->links() }}
    </div>
</div>
@endsection
