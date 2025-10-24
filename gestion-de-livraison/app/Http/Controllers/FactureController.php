<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf; 
use App\Models\facture;
use App\Models\Colier;
use Illuminate\Http\Request;

class FactureController extends Controller
{

    // Exemple dans un contrôleur
public function __construct()
{
    $this->middleware('permission:facture-list')->only('index');
    $this->middleware('permission:facture-show')->only('show');
    $this->middleware('permission:facture-create')->only(['create', 'store']);
    $this->middleware('permission:facture-edit')->only(['edit', 'update']);
    $this->middleware('permission:facture-delete')->only('destroy');
}

  /*
public function index()
{
    $factures = facture::with('colier.client')->get();
    return view('factures.index', compact('factures'));
}
*/


public function index(Request $request)
{
    $query = Facture::with('colier.client');

    // Filtrer si l'utilisateur cherche quelque chose
    if ($search = $request->input('search')) {
        $query->where('titre', 'like', "%{$search}%")
              ->orWhere('reference', 'like', "%{$search}%")
              ->orWhereHas('colier.client', function($q) use ($search) {
                  $q->where('nom_complet', 'like', "%{$search}%");
              });
    }

    // Pagination (10 factures par page)
    $factures = $query->paginate(10);

    return view('factures.index', compact('factures'));
}


    public function create()
    {
        $coliers = Colier::with('client')->get();
        return view('factures.create', compact('coliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_fact' => 'required|date',
            'titre' => 'required|string|max:255',
            'total_ttc' => 'required|numeric|min:0',
            'reference' => 'required|string|max:100|unique:factures,reference',
            'id_colier' => 'required|exists:coliers,id',
        ]);

        Facture::create($request->all());

        return redirect()->route('factures.index')->with('success', 'Facture ajoutée avec succès.');
    }

    public function show(Facture $facture)
    {
        return view('factures.show', compact('facture'));
    }

    public function edit(Facture $facture)
    {
        $coliers = Colier::with('client')->get();
        return view('factures.edit', compact('facture', 'coliers'));
    }

    public function update(Request $request, Facture $facture)
    {
        $request->validate([
            'date_fact' => 'required|date',
            'titre' => 'required|string|max:255',
            'total_ttc' => 'required|numeric|min:0',
            'reference' => 'required|string|max:100|unique:factures,reference,' . $facture->id,
            'id_colier' => 'required|exists:coliers,id',
        ]);

        $facture->update($request->all());

        return redirect()->route('factures.index')->with('success', 'Facture modifiée.');
    }

    public function destroy(Facture $facture)
    {
        $facture->delete();
        return redirect()->route('factures.index')->with('success', 'Facture supprimée.');
    }




// ...

public function generatePdf(Facture $facture)
{
    // Charger la facture avec ses relations nécessaires
    $facture->load('colier.client'); 

    // Générer le PDF à partir de la vue
    $pdf = Pdf::loadView('factures.pdf', compact('facture'));

    // Retourner le PDF en téléchargement (ou en affichage avec stream)
    return $pdf->download('facture-' . $facture->id . '.pdf');
}

}


