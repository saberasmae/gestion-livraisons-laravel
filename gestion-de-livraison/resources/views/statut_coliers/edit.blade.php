@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-lg p-4">
    <h1 class="text-2xl font-semibold text-gray-800 mb-6 border-b pb-2">
         Modifier le Statut du Colis
    </h1>

    <form action="{{ route('stat_coliers.update', $stat_colier->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Si Admin → peut changer colis et livraison --}}
        @if(Auth::user()->hasRole('Admin'))
            {{-- Sélection du Colis --}}
            <div>
                <label for="id_colier" class="block text-gray-700 font-medium mb-1">Colis</label>
                <select name="id_colier" id="id_colier"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition"
                >
                    @foreach ($coliers as $colier)
                        <option value="{{ $colier->id }}" {{ $stat_colier->id_colier == $colier->id ? 'selected' : '' }}>
                            {{ $colier->numero }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Sélection de la Livraison --}}
            <div>
                <label for="id_livraison" class="block text-gray-700 font-medium mb-1">Livraison (Livreur)</label>
                <select name="id_livraison" id="id_livraison"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition"
                >
                    @foreach ($livraisons as $livraison)
                        <option value="{{ $livraison->id }}" {{ $stat_colier->id_livraison == $livraison->id ? 'selected' : '' }}>
                            {{ $livraison->user->name ?? '---' }}
                        </option>
                    @endforeach
                </select>
            </div>
        @else
            {{-- Si livreur → on affiche juste les infos, pas de modification --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Colis</label>
                <p class="px-3 py-2 bg-gray-100 rounded-md text-gray-700">
                    {{ $stat_colier->colier->numero ?? '---' }}
                </p>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Livraison (Livreur)</label>
                <p class="px-3 py-2 bg-gray-100 rounded-md text-gray-700">
                    {{ $stat_colier->livraison->user->name ?? '---' }}
                </p>
            </div>
        @endif

        {{-- Champ Statut (modifiable pour tout le monde) --}}
        <div>
            <label class="block text-gray-600 font-medium mb-1">Statut</label>
            <select
                name="statut"
                class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition"
            >
                <option value="En attente" {{ $stat_colier->statut == 'En attente' ? 'selected' : '' }}>En attente</option>
                <option value="En cours" {{ $stat_colier->statut == 'En cours' ? 'selected' : '' }}>En cours</option>
                <option value="Livré" {{ $stat_colier->statut == 'Livré' ? 'selected' : '' }}>Livré</option>
            </select>
        </div>

        {{-- Boutons --}}
        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('stat_coliers.index') }}"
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
