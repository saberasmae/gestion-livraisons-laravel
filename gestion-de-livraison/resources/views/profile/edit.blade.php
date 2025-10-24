@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-2xl p-6">
    <h1 class="text-2xl font-bold text-purple-700 mb-6">
        Modifier mon Profil
    </h1>

    @if (session('status') === 'profile-updated')
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded flex justify-between items-center">
            <span>Profil mis à jour avec succès !</span>
            <a href="{{ route('dashboard') }}" class="ml-4 bg-purple-600 text-white px-3 py-1 rounded hover:bg-purple-700 transition">
                Retour
            </a>
        </div>
    @else
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('PATCH')

            {{-- Nom --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Nom</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-purple-300 p-2">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-purple-300 p-2">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Téléphone --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-purple-300 p-2">
                @error('telephone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- CNI --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">CNI</label>
                <input type="text" name="CNI" value="{{ old('CNI', $user->CNI) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-purple-300 p-2">
                @error('CNI') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Adresse --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Adresse</label>
                <textarea name="adresse" rows="2"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-purple-300 p-2">{{ old('adresse', $user->adresse) }}</textarea>
                @error('adresse') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

           {{-- Jour de repos --}}
<div>
    <label class="block text-gray-700 font-medium mb-1">Jour de repos</label>
    <select name="jour_de_repos"
        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-purple-300 p-2">
        <option value="">-- Sélectionnez un jour --</option>
        <option value="Lundi" {{ old('jour_de_repos', $user->jour_de_repos) == 'Lundi' ? 'selected' : '' }}>Lundi</option>
        <option value="Mardi" {{ old('jour_de_repos', $user->jour_de_repos) == 'Mardi' ? 'selected' : '' }}>Mardi</option>
        <option value="Mercredi" {{ old('jour_de_repos', $user->jour_de_repos) == 'Mercredi' ? 'selected' : '' }}>Mercredi</option>
        <option value="Jeudi" {{ old('jour_de_repos', $user->jour_de_repos) == 'Jeudi' ? 'selected' : '' }}>Jeudi</option>
        <option value="Vendredi" {{ old('jour_de_repos', $user->jour_de_repos) == 'Vendredi' ? 'selected' : '' }}>Vendredi</option>
        <option value="Samedi" {{ old('jour_de_repos', $user->jour_de_repos) == 'Samedi' ? 'selected' : '' }}>Samedi</option>
        <option value="Dimanche" {{ old('jour_de_repos', $user->jour_de_repos) == 'Dimanche' ? 'selected' : '' }}>Dimanche</option>
    </select>
    @error('jour_de_repos')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>


            {{-- Horaire de travail --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Horaire de travail</label>
                <input type="text" name="horaire_de_travail" value="{{ old('horaire_de_travail', $user->horaire_de_travail) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-purple-300 p-2">
                @error('horaire_de_travail') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Boutons --}}
            <div class="flex gap-4 mt-6">
                <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
                    Sauvegarder
                </button>
                <a href="{{ route('profile.show') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                    Annuler
                </a>
            </div>
        </form>
    @endif
</div>
@endsection
