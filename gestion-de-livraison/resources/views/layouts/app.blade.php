<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS & Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Alpine.js -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in': 'fadeIn 0.2s ease-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'pulse-soft': 'pulseSoft 2s infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(-10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        slideDown: {
                            '0%': { opacity: '0', transform: 'translateY(-20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        pulseSoft: {
                            '0%, 100%': { opacity: '0.5' },
                            '50%': { opacity: '0.8' }
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .navbar-gradient {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }
        
        .navbar-item-hover:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
        
        .mobile-menu {
            display: none;
        }
        
        .mobile-menu.active {
            display: block;
            animation: slideDown 0.3s ease-out;
        }

        .profile-dropdown {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.9));
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 font-sans antialiased">

    <!-- Navbar Horizontale Fixe -->
    <nav class="fixed top-0 left-0 right-0 navbar-gradient shadow-2xl z-50" x-data="{ 
        mobileMenuOpen: false, 
        gestionOpen: false,
        transportOpen: false,
        businessOpen: false,
        profileOpen: false
    }">
        <div class="px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo et Titre -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-cube text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Gestion Livraison</h2>
                        <p class="text-white/70 text-xs hidden sm:block">Système de gestion</p>
                    </div>
                </div>

                <!-- Menu Principal - Desktop -->
                <div class="hidden lg:flex items-center space-x-2">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" 
                       class="navbar-item-hover flex items-center px-4 py-2 rounded-xl transition-all duration-300 text-white/90 hover:text-white {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-home text-sm mr-2"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    @role('Admin')
                    <!-- Gestion (Dropdown) -->
                    <div class="relative" @mouseenter="gestionOpen = true" @mouseleave="gestionOpen = false">
                        <button class="navbar-item-hover flex items-center px-4 py-2 rounded-xl transition-all duration-300 text-white/90 hover:text-white">
                            <i class="fas fa-cog text-sm mr-2"></i>
                            <span class="font-medium">Gestion</span>
                            <i class="fas fa-chevron-down text-xs ml-2 transition-transform duration-300" :class="{ 'rotate-180': gestionOpen }"></i>
                        </button>
                        <div x-show="gestionOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform translate-y-2"
                             class="absolute top-full left-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-gray-200 py-2"
                             style="display: none;">
                            <a href="{{ route('roles.index') }}" 
                               class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('roles.*') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                <i class="fas fa-key text-sm mr-3 text-gray-400"></i>
                                <span>Rôles</span>
                            </a>
                            <a href="{{ route('users.index') }}" 
                               class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('users.*') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                <i class="fas fa-users text-sm mr-3 text-gray-400"></i>
                                <span>Utilisateurs</span>
                            </a>
                        </div>
                    </div>
                    @endrole

                    <!-- Transport (Dropdown) -->
                    <div class="relative" @mouseenter="transportOpen = true" @mouseleave="transportOpen = false">
                        <button class="navbar-item-hover flex items-center px-4 py-2 rounded-xl transition-all duration-300 text-white/90 hover:text-white">
                            <i class="fas fa-truck text-sm mr-2"></i>
                            <span class="font-medium">Transport</span>
                            <i class="fas fa-chevron-down text-xs ml-2 transition-transform duration-300" :class="{ 'rotate-180': transportOpen }"></i>
                        </button>
                        <div x-show="transportOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform translate-y-2"
                             class="absolute top-full left-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-gray-200 py-2"
                             style="display: none;">
                            <a href="{{ route('poids_tarifs.index') }}" 
                               class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('poids_tarifs.*') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                <i class="fas fa-weight-hanging text-sm mr-3 text-gray-400"></i>
                                <span>Poids Tarifs</span>
                            </a>
                            <a href="{{ route('moyn_transps.index') }}" 
                               class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('moyn_transps.*') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                <i class="fas fa-car text-sm mr-3 text-gray-400"></i>
                                <span>Moyens Transport</span>
                            </a>
                            <a href="{{ route('livraisons.index') }}" 
                               class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('livraisons.*') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                <i class="fas fa-truck text-sm mr-3 text-gray-400"></i>
                                <span>Livraisons</span>
                            </a>
                        </div>
                    </div>

                    <!-- Business (Dropdown) -->
                    <div class="relative" @mouseenter="businessOpen = true" @mouseleave="businessOpen = false">
                        <button class="navbar-item-hover flex items-center px-4 py-2 rounded-xl transition-all duration-300 text-white/90 hover:text-white">
                            <i class="fas fa-briefcase text-sm mr-2"></i>
                            <span class="font-medium">Business</span>
                            <i class="fas fa-chevron-down text-xs ml-2 transition-transform duration-300" :class="{ 'rotate-180': businessOpen }"></i>
                        </button>
                        <div x-show="businessOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform translate-y-2"
                             class="absolute top-full left-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-gray-200 py-2"
                             style="display: none;">
                            <a href="{{ route('clients.index') }}" 
                               class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('clients.*') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                <i class="fas fa-user-tie text-sm mr-3 text-gray-400"></i>
                                <span>Clients</span>
                            </a>
                            <a href="{{ route('coliers.index') }}" 
                               class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('coliers.*') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                <i class="fas fa-box text-sm mr-3 text-gray-400"></i>
                                <span>Coliers</span>
                            </a>
                            <a href="{{ route('stat_coliers.index') }}" 
                               class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('stat_coliers.*') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                <i class="fas fa-tags text-sm mr-3 text-gray-400"></i>
                                <span>Statuts Coliers</span>
                            </a>
                            @role('Admin')
                            <a href="{{ route('factures.index') }}" 
                               class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('factures.*') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                <i class="fas fa-file-invoice text-sm mr-3 text-gray-400"></i>
                                <span>Factures</span>
                            </a>
                            @endrole
                        </div>
                    </div>
                </div>

                <!-- Recherche et Profil -->
                <div class="flex items-center space-x-4">
                    <!-- Recherche -->
                    <div class="hidden md:block relative">
                        <form action="{{ url()->current() }}" method="GET">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-white/60"></i>
                            </div>
                            <input
                                type="text"
                                name="search"
                                placeholder="Rechercher..."
                                value="{{ request('search') }}"
                                class="block w-64 pl-10 pr-4 py-2 border-0 rounded-xl bg-white/20 backdrop-blur-sm text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all duration-300"
                            >
                        </form>
                    </div>

                    @auth
                    <!-- Profil -->
                    <div class="relative" @mouseenter="profileOpen = true" @mouseleave="profileOpen = false">
                        <button class="flex items-center space-x-2 rounded-xl p-3 transition-all duration-300 bg-white/20 hover:bg-white/30 backdrop-blur-sm">
                            <div class="w-8 h-8 bg-white/30 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-circle text-white text-lg"></i>
                            </div>
                            <div class="hidden sm:block text-left">
                                <p class="text-white font-semibold text-sm">{{ Auth::user()->name }}</p>
                                @php
                                    $role = Auth::user()->roles->first()?->name ?? 'Aucun';
                                @endphp
                                <p class="text-white/80 text-xs">{{ $role }}</p>
                            </div>
                            <i class="fas fa-chevron-down text-white/80 text-xs transition-transform duration-300" :class="{ 'rotate-180': profileOpen }"></i>
                        </button>

                        <!-- Menu Profil -->
                        <div x-show="profileOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform translate-y-2"
                             class="absolute top-full right-0 mt-2 w-56 rounded-xl shadow-2xl bg-gray-900 border-2 border-gray-800"
                             style="display: none;">
                            <div class="px-4 py-3 border-b border-gray-700 bg-gray-800">
                                <p class="font-semibold text-white">{{ Auth::user()->name }}</p>
                                <p class="text-sm text-gray-300">{{ $role }}</p>
                            </div>

                            <a href="{{ route('profile.show') }}" 
                               class="flex items-center px-4 py-3 text-gray-100 hover:bg-gray-800 transition-colors">
                                <i class="fas fa-user-cog text-sm mr-3 text-indigo-400"></i>
                                <span>Mon Profil</span>
                            </a>

                            <hr class="my-2 border-gray-700">

                            <form method="POST" action="{{ route('logout') }}" class="inline w-full">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center w-full px-4 py-3 text-red-400 hover:bg-red-950 hover:text-red-300 transition-colors rounded-b-xl">
                                    <i class="fas fa-sign-out-alt text-sm mr-3"></i>
                                    <span>Déconnexion</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endauth
                    <!-- Menu Mobile Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            class="lg:hidden p-2 text-white rounded-xl hover:bg-white/20 transition-colors">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Menu Mobile -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-4"
                 class="lg:hidden mt-4 pt-4 border-t border-white/20"
                 style="display: none;">
                
                <div class="space-y-2">
                    <!-- Dashboard Mobile -->
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center px-4 py-3 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                        <i class="fas fa-home mr-3"></i>
                        <span>Dashboard</span>
                    </a>

                    @role('Admin')
                    <!-- Gestion Mobile -->
                    <div class="space-y-1">
                        <p class="px-4 py-2 text-white/70 text-sm font-medium">GESTION</p>
                        <a href="{{ route('roles.index') }}" class="flex items-center px-6 py-2 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                            <i class="fas fa-key mr-3 text-sm"></i>
                            <span>Rôles</span>
                        </a>
                        <a href="{{ route('users.index') }}" class="flex items-center px-6 py-2 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                            <i class="fas fa-users mr-3 text-sm"></i>
                            <span>Utilisateurs</span>
                        </a>
                    </div>
                    @endrole

                    <!-- Transport Mobile -->
                    <div class="space-y-1">
                        <p class="px-4 py-2 text-white/70 text-sm font-medium">TRANSPORT</p>
                        <a href="{{ route('poids_tarifs.index') }}" class="flex items-center px-6 py-2 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                            <i class="fas fa-weight-hanging mr-3 text-sm"></i>
                            <span>Poids Tarifs</span>
                        </a>
                        <a href="{{ route('moyn_transps.index') }}" class="flex items-center px-6 py-2 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                            <i class="fas fa-car mr-3 text-sm"></i>
                            <span>Moyens Transport</span>
                        </a>
                        <a href="{{ route('livraisons.index') }}" class="flex items-center px-6 py-2 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                            <i class="fas fa-truck mr-3 text-sm"></i>
                            <span>Livraisons</span>
                        </a>
                    </div>

                    <!-- Business Mobile -->
                    <div class="space-y-1">
                        <p class="px-4 py-2 text-white/70 text-sm font-medium">BUSINESS</p>
                        <a href="{{ route('clients.index') }}" class="flex items-center px-6 py-2 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                            <i class="fas fa-user-tie mr-3 text-sm"></i>
                            <span>Clients</span>
                        </a>
                        <a href="{{ route('coliers.index') }}" class="flex items-center px-6 py-2 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                            <i class="fas fa-box mr-3 text-sm"></i>
                            <span>Coliers</span>
                        </a>
                        <a href="{{ route('stat_coliers.index') }}" class="flex items-center px-6 py-2 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                            <i class="fas fa-tags mr-3 text-sm"></i>
                            <span>Statuts Coliers</span>
                        </a>
                        @role('Admin')
                        <a href="{{ route('factures.index') }}" class="flex items-center px-6 py-2 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-colors">
                            <i class="fas fa-file-invoice mr-3 text-sm"></i>
                            <span>Factures</span>
                        </a>
                        @endrole
                    </div>

                    <!-- Recherche Mobile -->
                    <div class="px-4 py-3">
                        <form action="{{ url()->current() }}" method="GET">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-white/60"></i>
                                </div>
                                <input
                                    type="text"
                                    name="search"
                                    placeholder="Rechercher..."
                                    value="{{ request('search') }}"
                                    class="block w-full pl-10 pr-4 py-3 border-0 rounded-xl bg-white/20 backdrop-blur-sm text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50"
                                >
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu Principal -->
    <div class="pt-20 min-h-screen flex flex-col">
        <!-- Contenu -->
        <main class="flex-1 p-8 animate-fade-in">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white/60 backdrop-blur-sm border-t border-gray-200/50 py-6 mt-8">
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    © {{ date('Y') }} - 
                    <span class="font-semibold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        Gestion Livraison
                    </span>
                    - Tous droits réservés
                </p>
            </div>
        </footer>
    </div>

</body>
</html>