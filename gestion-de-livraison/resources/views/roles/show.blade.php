@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-gray-50 p-8 mt-10 rounded-2xl shadow-lg">
    <!-- En-tête -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800"> Détails du Rôle</h2>
        <a href="{{ route('roles.index') }}"   class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
                
           🔙 Retour
        </a>
    </div>

    <!-- Détails du rôle -->
    <div class="space-y-6">
        <!-- Nom du rôle -->
        <div>
            <p class="text-gray-600 font-medium mb-1">Nom du rôle :</p>
            <p class="text-lg font-bold text-gray-800">{{ $role->name }}</p>
        </div>

        <!-- Permissions -->
        <div>
            <p class="text-gray-600 font-medium mb-1">Permissions :</p>
            @if (!empty($rolePermissions) && count($rolePermissions) > 0)
                <div class="flex flex-wrap gap-2">
                    @foreach ($rolePermissions as $v)
                        <span class="inline-block bg-rose-500 text-white text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $v->name }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-sm italic text-gray-500">Aucune permission assignée</p>
            @endif
        </div>
    </div>
</div>
@endsection
