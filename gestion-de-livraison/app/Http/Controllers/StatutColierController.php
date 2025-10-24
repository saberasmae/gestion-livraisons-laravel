<?php

namespace App\Http\Controllers;

use App\Models\StatutColier;
use App\Models\Colier;
use App\Models\Livraison;
use Illuminate\Http\Request;

class StatutColierController extends Controller
{

    // Exemple dans un contrôleur
public function __construct()
{
    $this->middleware('permission:statut-colier-list')->only('index');
    $this->middleware('permission:statut-colier-show')->only('show');
    $this->middleware('permission:statut-colier-create')->only(['create', 'store']);
    $this->middleware('permission:statut-colier-edit')->only(['edit', 'update']);
    $this->middleware('permission:statut-colier-delete')->only('destroy');
}

   /* public function index()
    {
        $statuts = StatutColier::with(['colier', 'livraison'])->get();
        return view('statut_coliers.index', compact('statuts'));
    }
*/

public function index()
{
    $query = StatutColier::with (['colier', 'livraison']);

    if (auth()->user()->hasRole('Livreur')) {
        $query->whereHas('livraison', function ($q) {
            $q->where('id_user', auth()->id());
        });
    }

    $statuts = $query->paginate(10);
    return view('statut_coliers\index', compact('statuts'));
}


    public function create()
    {
        $coliers = Colier::all();
        $livraisons = Livraison::all();
        return view('statut_coliers\create', compact('coliers', 'livraisons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_colier' => 'required|exists:coliers,id',
            'id_livraison' => 'required|exists:livraisons,id',
            'statut' => 'required|string|max:100',
        ]);

        StatutColier::create($request->all());

        return redirect()->route('stat_coliers.index')->with('success', 'Statut du colier ajouté.');
    }

   public function show($id)
{
    $statuts = StatutColier::with(['colier', 'livraison.user'])->findOrFail($id);

    return view('statut_coliers\show', compact('statuts'));
}




    public function edit(StatutColier $stat_colier)                   
    {
        $coliers = Colier::all();
        $livraisons = Livraison::all();
        return view('statut_coliers\edit', compact('stat_colier', 'coliers', 'livraisons'));
    }

    public function update(Request $request, StatutColier $stat_colier)
    {
        $request->validate([
            'id_colier' => 'required|exists:coliers,id',
            'id_livraison' => 'required|exists:livraisons,id',
            'statut' => 'required|string|max:100',
        ]);

       $stat_colier->update($request->all());

        return redirect()->route('stat_coliers.index')->with('success', 'Statut du colier modifié.');
    }

   public function destroy(StatutColier $stat_colier)
{
    $stat_colier->delete();
    return redirect()->route('stat_coliers.index')->with('success', 'Statut supprimé.');
}

}
