<?php 

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Colier;
use App\Models\Livraison;
use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Si admin → accès à toutes les données
        if ($user->hasRole('Admin')) {
            $totalClients = Client::count();
            $totalColiers = Colier::count();
            $totalLivraisons = Livraison::count();

            // Récupération des données récentes pour l'admin
            $recentColiers = Colier::with('client')
                ->orderBy('created_at', 'desc')
                ->paginate(5, ['*'], 'coliers_page');

           $recentClients = Client::withCount(['coliers'])

                ->orderBy('created_at', 'desc')
                ->paginate(5, ['*'], 'clients_page');

            $recentLivraisons = Livraison::with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(5, ['*'], 'livraisons_page');

            // Graphiques pour admin
            $livraisonsByDay = Livraison::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
                ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('total', 'date')
                ->toArray();

            $clientsByDay = Client::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
                ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('total', 'date')
                ->toArray();

            $coliersByDay = Colier::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
                ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('total', 'date')
                ->toArray();
        }
        // Si livreur → données filtrées par ses livraisons
        else {
            // Récupération des livraisons du livreur
            $userLivraisons = Livraison::where('id_user', $user->id)->pluck('id');

            // Coliers liés aux livraisons du livreur via table pivot stat_coliers
            $userColiersIds = DB::table('stat_coliers')
                ->whereIn('id_livraison', $userLivraisons)
                ->pluck('id_colier');

            // Clients liés aux coliers du livreur
            $userClientsIds = Colier::whereIn('id', $userColiersIds)
                ->pluck('id_client')
                ->unique();

            // Totaux pour le livreur
            $totalClients = $userClientsIds->count();
            $totalColiers = $userColiersIds->count();
            $totalLivraisons = $userLivraisons->count();

            // Données récentes pour le livreur
            $recentColiers = Colier::whereIn('id', $userColiersIds)
                ->with('client')
                ->orderBy('created_at', 'desc')
                ->paginate(5, ['*'], 'coliers_page');

            $recentClients = Client::whereIn('id', $userClientsIds)
                ->withCount([
                    'coliers' => function($q) use ($userColiersIds) {
                        $q->whereIn('id', $userColiersIds);
                    }
                ])
                ->orderBy('created_at', 'desc')
                ->paginate(5, ['*'], 'clients_page');

            $recentLivraisons = Livraison::whereIn('id', $userLivraisons)
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(5, ['*'], 'livraisons_page');

            // Graphiques pour le livreur (données filtrées)
            $livraisonsByDay = Livraison::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
                ->whereIn('id', $userLivraisons)
                ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('total', 'date')
                ->toArray();

            $clientsByDay = Client::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
                ->whereIn('id', $userClientsIds)
                ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('total', 'date')
                ->toArray();

            $coliersByDay = Colier::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
                ->whereIn('id', $userColiersIds)
                ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('total', 'date')
                ->toArray();
        }

        // Générer la série de dates sur 7 jours
        $dates = [];
        $datesFormatted = [];
        $startDate = now()->subDays(6)->startOfDay();
        
        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dates[] = $date->format('Y-m-d');
            $datesFormatted[] = $date->format('d/m');
        }

        // Compléter les données manquantes avec 0
        $livraisonsData = [];
        $clientsData = [];
        $coliersData = [];
        
        foreach ($dates as $date) {
            $livraisonsData[] = $livraisonsByDay[$date] ?? 0;
            $clientsData[] = $clientsByDay[$date] ?? 0;
            $coliersData[] = $coliersByDay[$date] ?? 0;
        }

        // Statistiques supplémentaires
        $stats = [
            'totalClients' => $totalClients,
            'totalColiers' => $totalColiers,
            'totalLivraisons' => $totalLivraisons,
            'isAdmin' => $user->hasRole('Admin'),
        ];

        return view('dashboard', compact(
            'totalClients', 
            'totalColiers', 
            'totalLivraisons',
            'recentColiers', 
            'recentClients', 
            'recentLivraisons',
            'dates', 
            'datesFormatted',
            'livraisonsData', 
            'clientsData',
            'coliersData',
            'stats'
        ));
    }
}