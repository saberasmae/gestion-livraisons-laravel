<?php

namespace App\Http\Controllers;

use App\Models\Colier;
use App\Models\Client;
use App\Models\MoynTrans;
use Illuminate\Http\Request;

class ColierController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:colier-list')->only('index');
        $this->middleware('permission:colier-show')->only('show');
        $this->middleware('permission:colier-create')->only(['create', 'store']);
        $this->middleware('permission:colier-edit')->only(['edit', 'update']);
        $this->middleware('permission:colier-delete')->only('destroy');
    }

    /**
     * Liste des coliers (le livreur ne voit que les siens)
     */
   public function index(Request $request)
{
    $user = auth()->user();
    $query = Colier::query();

    if ($user->hasRole('Livreur')) {
        $query->whereHas('livraison', function ($q) use ($user) {
            $q->where('id_user', $user->id);
        });
    }

    if ($search = $request->input('search')) {
        $query->where(function ($q) use ($search) {
            $q->where('description', 'like', "%{$search}%")
              ->orWhere('poids', 'like', "%{$search}%")
              ->orWhere('code_suivi', 'like', "%{$search}%");
        });
    }

    $coliers = $query->paginate(10);

    return view('colier.index', compact('coliers'));
}


public function create()
{
    $clients = Client::all();
    $moynTrans = MoynTrans::all();

    return view('colier.create', compact('clients', 'moynTrans'));
}

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'numero' => 'required|string|max:50|unique:coliers,numero',
            'description' => 'nullable|string',
            'statut' => 'required|string|max:100',
            'adresse_recept' => 'required|string',
            'id_client' => 'required|exists:clients,id',
            'id_moyn_transps' => 'required|exists:moyn_transps,id',
        ]);

        Colier::create($request->all());

        return redirect()->route('coliers.index')->with('success', 'Colier ajouté avec succès.');
    }

    /**
     * Affichage d’un colier (le livreur ne voit que les siens)
     */
    public function show(Colier $colier)
    {
        $user = auth()->user();

        if ($user->hasRole('livreur') && $colier->livreur_id !== $user->id) {
            abort(403, 'Accès refusé');
        }

        return view('colier.show', compact('colier'));
    }

    /**
     * Édition (Admin et livreur seulement pour ses coliers)
     */
    public function edit(Colier $colier)
    {
        $user = auth()->user();

        if ($user->hasRole('livreur') && $colier->livreur_id !== $user->id) {
            abort(403, 'Accès refusé');
        }

        $clients = Client::all();
        $moynTrans = MoynTrans::all();

        return view('colier.edit', compact('colier', 'clients', 'moynTrans'));
    }

    public function update(Request $request, Colier $colier)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'numero' => 'required|string|max:50|unique:coliers,numero,' . $colier->id,
            'description' => 'nullable|string',
            'statut' => 'required|string|max:100',
            'adresse_recept' => 'required|string',
            'id_client' => 'required|exists:clients,id',
            'id_moyn_transps' => 'required|exists:moyn_transps,id',
        ]);

        $colier->update($request->all());

        return redirect()->route('coliers.index')->with('success', 'Colier modifié.');
    }

    public function destroy(Colier $colier)
    {
        $user = auth()->user();

        if ($user->hasRole('livreur') && $colier->livreur_id !== $user->id) {
            abort(403, 'Accès refusé');
        }

        $colier->delete();

        return redirect()->route('coliers.index')->with('success', 'Colier supprimé.');
    }
}
