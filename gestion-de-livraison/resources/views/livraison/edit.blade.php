@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-2xl shadow-md mt-10">
    <h1 class="text-2xl font-semibold text-gray-700 mb-6 flex items-center">
        Modifier la Livraison
    </h1>

    <form action="{{ route('livraisons.update', $livraison->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Si Admin → peut changer le livreur --}}
        @if(Auth::user()->hasRole('Admin'))
            <div>
                <label for="id_user" class="block mb-2 text-sm font-medium text-gray-600">Livreur</label>
                <select name="id_user" id="id_user" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ $livraison->id_user == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        @else
            {{-- Si Livreur → affiche juste en lecture seule --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-600">Livreur</label>
                <p class="px-4 py-2 bg-gray-100 rounded-md text-gray-700">
                    {{ $livraison->user->name }}
                </p>
            </div>
        @endif

        {{-- Moyen de transport (modifiable par tout le monde) --}}
        <div>
            <label for="id_moyn_transps" class="block mb-2 text-sm font-medium text-gray-600">Moyen de Transport</label>
            <select name="id_moyn_transps" id="id_moyn_transps" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                @foreach ($moynTrans as $moyn)
                    <option value="{{ $moyn->id }}" {{ $livraison->id_moyn_transps == $moyn->id ? 'selected' : '' }}>
                        {{ $moyn->matricule }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Boutons --}}
        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('livraisons.index') }}"
               class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-full shadow transition">
                🔙 Retour à la liste
            </a>

            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection
