<?php

namespace App\Http\Controllers;

use App\Models\PoidsTarif;
use Illuminate\Http\Request;

class PoidsTarifController extends Controller
{

    // Exemple dans un contrôleur
public function __construct()
{
    $this->middleware('permission:poids-tarif-list')->only('index');
    $this->middleware('permission:poids-tarif-show')->only('show');
    $this->middleware('permission:poids-tarif-create')->only(['create', 'store']);
    $this->middleware('permission:poids-tarif-edit')->only(['edit', 'update']);
    $this->middleware('permission:poids-tarif-delete')->only('destroy');
}

    /*public function index()
    {
        $poidsTarifs = PoidsTarif::all();
        return view('poids_tarifs.index', compact('poidsTarifs'));
    }
*/


public function index(Request $request)
{
    $query = PoidsTarif::query();

    // Filtrer si recherche
    if ($search = $request->input('search')) {
        $query->where('ville', 'like', "%{$search}%")
              ->orWhere('poids_min', 'like', "%{$search}%")
              ->orWhere('poids_max', 'like', "%{$search}%")
              ->orWhere('prix', 'like', "%{$search}%");
    }

    // Pagination (10 par page)
    $poidsTarifs = $query->paginate(10);

    return view('poids_tarifs.index', compact('poidsTarifs'));
}

    public function create()
    {
        return view('poids_tarifs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'poids_min' => 'required|numeric|min:0',
            'poids_max' => 'required|numeric|gt:poids_min',
            'prix' => 'required|numeric|min:0',
            'ville' => 'required|string|max:255',
        ]);

        PoidsTarif::create($request->all());

        return redirect()->route('poids_tarifs.index')->with('success', 'Tarif de poids ajouté.');
    }

    public function show(PoidsTarif $poidsTarif)
    {
        return view('poids_tarifs.show', compact('poidsTarif'));
    }

   
    public function edit(PoidsTarif $poidsTarif)
{
    return view('poids_tarifs.edit', compact('poidsTarif'));
}


    public function update(Request $request, PoidsTarif $poidsTarif)
    {
        $request->validate([
            'poids_min' => 'required|numeric|min:0',
            'poids_max' => 'required|numeric|gt:poids_min',
            'prix' => 'required|numeric|min:0',
            'ville' => 'required|string|max:255',
        ]);

        $poidsTarif->update($request->all());

        return redirect()->route('poids_tarifs.index')->with('success', 'Tarif de poids modifié.');
    }
 public function destroy(PoidsTarif $poidsTarif)
    {
        $poidsTarif->delete();
        return redirect()->route('poids_tarifs.index')->with('success', 'Tarif de poids supprimé.');
    }
}