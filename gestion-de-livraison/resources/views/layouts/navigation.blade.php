<aside class="w-64 h-screen bg-white shadow-md">
    <div class="p-6 border-b">
        <h2 class="text-xl font-semibold text-gray-700">📋 Menu Principal</h2>
    </div>

    <nav class="mt-4 flex flex-col gap-1 px-4 text-sm">
        {{-- Dashboard --}}
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <span class="w-5 text-center">🏠</span>
            <span class="ml-3">Dashboard</span>
        </x-nav-link>

         {{-- Rôles --}}
        <!-- Exemple d'un bouton dans la sidebar -->
@role('Admin')
    <li class="nav-item">
        <a href="{{ route('roles.index') }}" class="nav-link">
            <i class="fas fa-user-shield"></i>
            Gérer les Rôles
        </a>
    </li>
@endrole
        {{-- Utilisateurs --}}
        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <span class="w-5 text-center">👥</span>
            <span class="ml-3">Utilisateurs</span>
        </x-nav-link>
         
        {{-- Poids Tarifs --}}
        <x-nav-link :href="route('poids_tarifs.index')" :active="request()->routeIs('poids_tarifs.*')" class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <span class="w-5 text-center">⚖️</span>
            <span class="ml-3">Poids Tarifs</span>
        </x-nav-link>

         {{-- Moyens de Transport --}}
        <x-nav-link :href="route('moyn_transps.index')" :active="request()->routeIs('moyn_transps.*')" class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <span class="w-5 text-center">🚗</span>
            <span class="ml-3">Moyens Transport</span>
        </x-nav-link>

         {{-- Livraisons --}}
        <x-nav-link :href="route('livraisons.index')" :active="request()->routeIs('livraisons.*')" class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <span class="w-5 text-center">🚚</span>
            <span class="ml-3">Livraisons</span>
        </x-nav-link>

        {{-- Clients --}}
        <x-nav-link :href="route('clients.index')" :active="request()->routeIs('clients.*')" class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <span class="w-5 text-center">🧾</span>
            <span class="ml-3">Clients</span>
        </x-nav-link>

        {{-- Coliers --}}
        <x-nav-link :href="route('coliers.index')" :active="request()->routeIs('coliers.*')" class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <span class="w-5 text-center">📦</span>
            <span class="ml-3">Coliers</span>
        </x-nav-link>

        {{-- Factures --}}
        <x-nav-link :href="route('factures.index')" :active="request()->routeIs('factures.*')" class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <span class="w-5 text-center">🧾</span>
            <span class="ml-3">Factures</span>
        </x-nav-link>

       

       

        {{-- Statuts Coliers --}}
        <x-nav-link :href="route('stat_coliers.index')" :active="request()->routeIs('stat_coliers.*')" class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            <span class="w-5 text-center">🏷️</span>
            <span class="ml-3">Statuts Coliers</span>
        </x-nav-link>

       
       


    </nav>
</aside>
