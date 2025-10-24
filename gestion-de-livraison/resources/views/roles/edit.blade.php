@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto mt-10 bg-white rounded-2xl shadow-lg p-6">
        <!-- Titre -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Modifier le Rôle</h2>
            <a href="{{ route('roles.index') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white font-semibold px-4 py-2 rounded-md transition">
                Retour
            </a>
        </div>

        <!-- Affichage des erreurs -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-300">
                <strong>Oups !</strong> Problème avec votre saisie.
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Formulaire de modification -->
        <form action="{{ route('roles.update', $role->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PATCH')

            <!-- Nom du rôle -->
           <div>
    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom du rôle :</label>
    <select id="name" name="name"
        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm px-4 py-2">
        <option value="admin" {{ $role->name == 'admin' ? 'selected' : '' }}>Admin</option>
        <option value="livreur" {{ $role->name == 'livreur' ? 'selected' : '' }}>Livreur</option>
    </select>
</div>


            <!-- Permissions -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Permissions :</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($permission as $value)
                        <label class="flex items-center space-x-2 text-sm text-gray-600">
                            <input type="checkbox" name="permission[]" value="{{ $value->name }}"
                                {{ in_array($value->id, $rolePermissions) ? 'checked' : '' }}
                                class="rounded text-indigo-600 focus:ring-indigo-500 border-gray-300">
                            <span>{{ $value->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Bouton de soumission -->
            <div class="text-center">
                <button type="submit"
                    class="bg-indigo-500 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
@endsection
