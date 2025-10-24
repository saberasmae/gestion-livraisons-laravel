@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-6 py-10">
    <div class="w-full max-w-3xl bg-white shadow-lg rounded-2xl p-8 text-sm leading-tight">
        <h1 class="text-2xl font-bold mb-6 text-gray-800 text-center">👤 Détail de l'utilisateur</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <strong class="block text-gray-700 mb-1">Nom :</strong>
                <p class="text-sm text-gray-800">{{ $user->name }}</p>
            </div>

            <div>
                <strong class="block text-gray-700 mb-1">Email :</strong>
                <p class="text-sm text-gray-800">{{ $user->email }}</p>
            </div>

            <div>
                <strong class="block text-gray-700 mb-1">Téléphone :</strong>
                <p class="text-sm text-gray-800">{{ $user->telephone }}</p>
            </div>

            <div>
                <strong class="block text-gray-700 mb-1">CNI :</strong>
                <p class="text-sm text-gray-800">{{ $user->CNI }}</p>
            </div>

            <div>
                <strong class="block text-gray-700 mb-1">Adresse :</strong>
                <p class="text-sm text-gray-800">{{ $user->adresse }}</p>
            </div>

            <div>
                <strong class="block text-gray-700 mb-1">Jour de repos :</strong>
                <p class="text-sm text-gray-800">{{ $user->jour_de_repos ?? '-' }}</p>
            </div>

            <div>
                <strong class="block text-gray-700 mb-1">Horaire de travail :</strong>
                <p class="text-sm text-gray-800">{{ $user->horaire_de_travail ?? '-' }}</p>
            </div>

            <div>
                <strong class="block text-gray-700 mb-1">Rôles :</strong>
                @if($user->roles->count())
                    @foreach($user->roles as $role)
                        <span class="inline-block bg-green-600 text-white text-xs px-2 py-0.5 rounded-full mr-1">
                            {{ $role->name }}
                        </span>
                    @endforeach
                @else
                    <p class="italic text-gray-500 text-xs">Aucun rôle attribué</p>
                @endif
            </div>
        </div>

        <div class="flex justify-center mt-8">
            <a href="{{ route('users.index') }}"
               class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-full text-sm shadow transition">
                🔙 Retour
            </a>
        </div>
    </div>
</div>
@endsection
