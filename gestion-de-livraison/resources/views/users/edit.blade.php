@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
    <div class="w-full max-w-2xl bg-white shadow-md rounded-2xl p-6 text-sm">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">✏️ Modifier Utilisateur</h1>

        @if ($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <strong>Erreurs :</strong>
                <ul class="list-disc list-inside text-sm mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nom</label>
                <input name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-purple-400" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-purple-400" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nouveau mot de passe</label>
                <input type="password" name="password" placeholder="Laisser vide si inchangé"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-purple-400">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Téléphone</label>
                <input name="telephone" value="{{ old('telephone', $user->telephone) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-purple-400" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">CNI</label>
                <input name="CNI" value="{{ old('CNI', $user->CNI) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-purple-400" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Adresse</label>
                <input name="adresse" value="{{ old('adresse', $user->adresse) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-purple-400" required>
            </div>

           <div>
    <label for="jour_de_repos" class="block font-medium text-gray-700">Jour de repos</label>
    <select name="jour_de_repos" id="jour_de_repos" class="mt-1 w-full border-gray-300 rounded shadow-sm focus:ring-purple-500 focus:border-purple-500">
        <option value="">-- Choisir un jour --</option>
        <option value="Lundi" {{ old('jour_de_repos') == 'Lundi' ? 'selected' : '' }}>Lundi</option>
        <option value="Mardi" {{ old('jour_de_repos') == 'Mardi' ? 'selected' : '' }}>Mardi</option>
        <option value="Mercredi" {{ old('jour_de_repos') == 'Mercredi' ? 'selected' : '' }}>Mercredi</option>
        <option value="Jeudi" {{ old('jour_de_repos') == 'Jeudi' ? 'selected' : '' }}>Jeudi</option>
        <option value="Vendredi" {{ old('jour_de_repos') == 'Vendredi' ? 'selected' : '' }}>Vendredi</option>
        <option value="Samedi" {{ old('jour_de_repos') == 'Samedi' ? 'selected' : '' }}>Samedi</option>
        <option value="Dimanche" {{ old('jour_de_repos') == 'Dimanche' ? 'selected' : '' }}>Dimanche</option>
    </select>
</div>


            <div>
                <label class="block text-gray-700 font-medium mb-1">Horaire de travail</label>
                <input name="horaire_de_travail" value="{{ old('horaire_de_travail', $user->horaire_de_travail) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-purple-400">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Rôles</label>
                <select name="roles[]" multiple
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-purple-400" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role }}"
                            {{ in_array($role, old('roles', $userRole)) ? 'selected' : '' }}>
                            {{ $role }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Maintenez Ctrl (ou Cmd sur Mac) pour en sélectionner plusieurs.</p>
            </div>

           <div class="flex justify-between items-center mt-6">
    <!-- Bouton Retour à gauche -->
    <a href="{{ route('users.index') }}"
       class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-full shadow transition">
        🔙 Retour à la liste
    </a>

    <!-- Bouton Mettre à jour à droite -->
    <button type="submit"
            class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-full transition shadow">
        💾 Mettre à jour
    </button>
</div>

        </form>
       
    </div>
</div>
@endsection
