@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-md">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Créer un nouveau rôle</h2>
        <a href="{{ route('roles.index') }}"
           class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
            ← Retour
        </a>
    </div>

    <!-- Error messages -->
    @if ($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <strong>⚠️ Erreurs de validation :</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <form action="{{ route('roles.store') }}" method="POST" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label class="block text-gray-700 font-semibold mb-1" for="name">Nom du rôle</label>
            <input type="text" name="name" id="name" placeholder="Nom"
                   value="{{ old('name') }}"
                   class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
        </div>

        <!-- Permissions -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Permissions</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                @foreach($permission as $value)
                    <label class="flex items-center space-x-2 text-sm text-gray-700">
                        <input type="checkbox" name="permission[]" value="{{ $value->name }}"
                               class="text-purple-600 focus:ring-purple-500">
                        <span>{{ $value->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Submit button -->
        <div class="text-right">
            <button type="submit"
                    class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700 transition font-semibold">
                ✅ Enregistrer
            </button>
        </div>
    </form>

    <!-- Optional credit -->
    <p class="text-sm text-center text-gray-400 mt-6">
        <small>Tutorial by ItSolutionStuff.com</small>
    </p>
</div>
@endsection
