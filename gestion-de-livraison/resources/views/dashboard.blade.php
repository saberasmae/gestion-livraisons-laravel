@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/30 to-purple-50/40">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="glass-effect rounded-3xl p-8 border border-white/20 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent mb-2">
                            {{ auth()->user()->hasRole('Admin') ? 'Tableau de Bord - Administrateur' : 'Mon Tableau de Bord' }}
                        </h1>
                        <p class="text-slate-600 text-lg">
                            {{ auth()->user()->hasRole('Admin') ? 'Vue d\'ensemble complète du système' : 'Aperçu de votre activité en temps réel' }}
                        </p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-2xl">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Compteurs -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
            @php
            $counters = [
                ['icon' => 'users', 'color' => 'blue-cyan', 'label' => auth()->user()->hasRole('Admin') ? 'Total Clients' : 'Mes Clients', 'value' => $totalClients],
                ['icon' => 'box', 'color' => 'emerald-teal', 'label' => auth()->user()->hasRole('Admin') ? 'Total Colis' : 'Mes Colis', 'value' => $totalColiers],
                ['icon' => 'truck', 'color' => 'violet-purple', 'label' => auth()->user()->hasRole('Admin') ? 'Total Livraisons' : 'Mes Livraisons', 'value' => $totalLivraisons]
            ];
            @endphp

            @foreach($counters as $counter)
            <div class="group relative hover:-translate-y-2 transition-all duration-500">
                <div class="absolute inset-0 bg-gradient-to-r from-{{ explode('-', $counter['color'])[0] }}-500/20 to-{{ explode('-', $counter['color'])[1] }}-500/20 rounded-3xl blur-xl group-hover:blur-2xl transition-all duration-500"></div>
                <div class="relative glass-effect rounded-3xl p-8 border border-white/30 shadow-2xl hover:shadow-3xl transition-all duration-500">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-{{ explode('-', $counter['color'])[0] }}-500 to-{{ explode('-', $counter['color'])[1] }}-500 rounded-2xl flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-{{ $counter['icon'] }} text-white text-xl"></i>
                        </div>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm font-semibold uppercase tracking-wider mb-2">{{ $counter['label'] }}</p>
                        <p class="text-4xl font-bold text-slate-800 mb-1">{{ $counter['value'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Sections détaillées -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @php
            $sections = [
                ['title' => 'Derniers Colis', 'subtitle' => 'Récemment ajoutés', 'color' => 'emerald-teal', 'icon' => 'box', 'data' => $recentColiers, 'route' => 'coliers.index', 'empty' => 'Aucun colis trouvé'],
                ['title' => 'Livraisons', 'subtitle' => 'Activité récente', 'color' => 'blue-indigo', 'icon' => 'truck', 'data' => $recentLivraisons, 'route' => 'livraisons.index', 'empty' => 'Aucune livraison trouvée'],
                ['title' => 'Clients', 'subtitle' => 'Derniers enregistrés', 'color' => 'violet-purple', 'icon' => 'user-friends', 'data' => $recentClients, 'route' => 'clients.index', 'empty' => 'Aucun client trouvé']
            ];
            @endphp

            @foreach($sections as $index => $section)
            <div class="group relative">
                <div class="absolute inset-0 bg-gradient-to-r from-{{ explode('-', $section['color'])[0] }}-500/10 to-{{ explode('-', $section['color'])[1] }}-500/10 rounded-3xl blur-xl"></div>
                <div class="relative glass-effect rounded-3xl border border-white/30 shadow-2xl overflow-hidden">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-{{ explode('-', $section['color'])[0] }}-500 to-{{ explode('-', $section['color'])[1] }}-500 p-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                                <i class="fas fa-{{ $section['icon'] }} text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">{{ $section['title'] }}</h3>
                                <p class="text-white/80 text-sm">{{ $section['subtitle'] }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="p-6">
                        <div class="space-y-4">
                            @forelse($section['data'] as $item)
                                <div class="flex items-center justify-between p-4 rounded-2xl bg-gradient-to-r from-slate-50/50 to-{{ explode('-', $section['color'])[0] }}-50/30 hover:from-{{ explode('-', $section['color'])[0] }}-50/50 hover:to-{{ explode('-', $section['color'])[0] }}-100/50 transition-all duration-300 border border-white/50">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-gradient-to-br from-{{ explode('-', $section['color'])[0] }}-400 to-{{ explode('-', $section['color'])[1] }}-500 rounded-xl flex items-center justify-center shadow-lg">
                                            <i class="fas fa-{{ $section['icon'] == 'user-friends' ? 'user' : str_replace('-', '', $section['icon']) }} text-white"></i>
                                        </div>
                                        <div>
                                            @if($index == 0)
                                                <p class="font-bold text-slate-800">{{ $item->titre }}</p>
                                                <p class="text-sm text-slate-500">#{{ $item->numero }}</p>
                                                @if($item->client)
                                                    <p class="text-xs text-slate-400">{{ $item->client->nom_complet }}</p>
                                                @endif
                                            @elseif($index == 1)
                                                <p class="font-bold text-slate-800">{{ $item->created_at->format('d/m/Y') }}</p>
                                                <p class="text-sm text-slate-500">ID: {{ $item->id }}</p>
                                                @if(auth()->user()->hasRole('Admin') && $item->user)
                                                    <p class="text-xs text-slate-400">{{ $item->user->name }}</p>
                                                @endif
                                            @else
                                                <p class="font-bold text-slate-800">{{ $item-> nom_complet }}</p>
                                                <p class="text-sm text-slate-500">{{ $item->num_telephone ?? 'N/A' }}</p>
                                                <span class="text-xs bg-emerald-100 text-emerald-600 px-2 py-1 rounded-full font-semibold">
                                                    {{ $item->coliers_count ?? 0 }} colis
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <i class="fas fa-{{ $section['icon'] }} text-slate-300 text-4xl mb-4"></i>
                                    <p class="text-slate-500">{{ $section['empty'] }}</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-6">
                            <a href="{{ route($section['route']) }}" 
                               class="flex items-center justify-center space-x-2 w-full py-3 px-4 bg-gradient-to-r from-{{ explode('-', $section['color'])[0] }}-500 to-{{ explode('-', $section['color'])[1] }}-500 hover:from-{{ explode('-', $section['color'])[0] }}-600 hover:to-{{ explode('-', $section['color'])[1] }}-600 text-white font-semibold rounded-2xl transition-all duration-300 shadow-lg hover:shadow-xl">
                                <span>Voir tout{{ $index == 0 ? 's les colis' : ($index == 1 ? 'es les livraisons' : 's les clients') }}</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Statistiques Admin -->
        @if(auth()->user()->hasRole('Admin'))
        <div class="mt-10">
            <div class="glass-effect rounded-3xl border border-white/30 shadow-2xl overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 p-6">
                    <h3 class="text-xl font-bold text-white mb-2">Statistiques Avancées</h3>
                    <p class="text-white/80 text-sm">Vue d'ensemble du système</p>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        @php
                        $stats = [
                            ['icon' => 'calendar-day', 'color' => 'purple-pink', 'value' => $totalLivraisons, 'label' => 'Livraisons totales'],
                            ['icon' => 'users-cog', 'color' => 'blue-indigo', 'value' => \App\Models\User::where('id', '!=', auth()->id())->count(), 'label' => 'Livreurs actifs'],
                            ['icon' => 'chart-pie', 'color' => 'emerald-teal', 'value' => number_format(($totalLivraisons > 0 ? ($totalColiers / $totalLivraisons) : 0), 1), 'label' => 'Colis/Livraison'],
                            ['icon' => 'percentage', 'color' => 'orange-red', 'value' => number_format(($totalClients > 0 ? ($totalColiers / $totalClients) : 0), 1), 'label' => 'Colis/Client']
                        ];
                        @endphp

                        @foreach($stats as $stat)
                        <div class="text-center p-4 rounded-2xl bg-gradient-to-br from-{{ explode('-', $stat['color'])[0] }}-50 to-{{ explode('-', $stat['color'])[1] }}-50 border border-white/50">
                            <div class="w-12 h-12 bg-gradient-to-br from-{{ explode('-', $stat['color'])[0] }}-500 to-{{ explode('-', $stat['color'])[1] }}-500 rounded-xl mx-auto mb-3 flex items-center justify-center">
                                <i class="fas fa-{{ $stat['icon'] }} text-white"></i>
                            </div>
                            <p class="text-2xl font-bold text-slate-800">{{ $stat['value'] }}</p>
                            <p class="text-sm text-slate-600">{{ $stat['label'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <style>
        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.25);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
        
        .hover\:-translate-y-2:hover { transform: translateY(-8px); }
    </style>
@endsection