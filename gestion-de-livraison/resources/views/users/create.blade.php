@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
    <div class="w-full max-w-xl bg-white shadow rounded-md p-4 space-y-3 text-sm">
        <h2 class="text-xl font-semibold text-gray-800 mb-4 text-center">
            👤 Ajouter un Utilisateur
        </h2>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded text-sm">
                <strong>Erreurs :</strong>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST" class="space-y-3">
            @csrf

            <div>
                <label for="name" class="block font-medium text-gray-700">Nom</label>
                <input type="text" name="name" id="name" class="mt-1 w-full border-gray-300 rounded shadow-sm focus:ring-purple-500 focus:border-purple-500" value="{{ old('name') }}" required>
            </div>

            <div>
                <label for="email" class="block font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" class="mt-1 w-full border-gray-300 rounded shadow-sm focus:ring-purple-500 focus:border-purple-500" value="{{ old('email') }}" required>
            </div>

            <div>
                <label for="password" class="block font-medium text-gray-700">Mot de passe</label>
                <input type="password" name="password" id="password" class="mt-1 w-full border-gray-300 rounded shadow-sm focus:ring-purple-500 focus:border-purple-500" required>
            </div>

            <div>
                <label for="telephone" class="block font-medium text-gray-700">Téléphone</label>
                <input type="text" name="telephone" id="telephone" class="mt-1 w-full border-gray-300 rounded shadow-sm focus:ring-purple-500 focus:border-purple-500" value="{{ old('telephone') }}">
            </div>

            <div>
                <label for="CNI" class="block font-medium text-gray-700">CNI</label>
                <input type="text" name="CNI" id="CNI" class="mt-1 w-full border-gray-300 rounded shadow-sm focus:ring-purple-500 focus:border-purple-500" value="{{ old('CNI') }}">
            </div>

            <div>
                <label for="adresse" class="block font-medium text-gray-700">Adresse</label>
                <input type="text" name="adresse" id="adresse" class="mt-1 w-full border-gray-300 rounded shadow-sm focus:ring-purple-500 focus:border-purple-500" value="{{ old('adresse') }}">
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
                <label for="horaire_de_travail" class="block font-medium text-gray-700">Horaire de travail</label>
                <input type="text" name="horaire_de_travail" id="horaire_de_travail" class="mt-1 w-full border-gray-300 rounded shadow-sm focus:ring-purple-500 focus:border-purple-500" value="{{ old('horaire_de_travail') }}">
            </div>

            <div>
                <label class="block font-medium text-gray-700 mb-1">Rôles</label>
                <div class="space-y-1">
                    @foreach ($roles as $role)
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="roles[]" value="{{ $role }}" class="form-checkbox text-purple-600" {{ (is_array(old('roles')) && in_array($role, old('roles'))) ? 'checked' : '' }}>
                            <span class="ml-2 text-gray-700">{{ $role }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="text-right pt-2">
                <button type="submit" class="bg-purple-600 text-white px-3 py-1.5 rounded hover:bg-purple-700 transition text-sm">
                    💾 Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
