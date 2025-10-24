<?php

namespace App\Http\Controllers;

use App\Models\MoynTrans;
use App\Models\PoidsTarif;
use Illuminate\Http\Request;

class MoynTranspController extends Controller
{

    // Exemple dans un contrôleur
public function __construct()
{
    $this->middleware('permission:moyn-transp-list')->only('index');
    $this->middleware('permission:moyn-transp-show')->only('show');
    $this->middleware('permission:moyn-transp-create')->only(['create', 'store']);
    $this->middleware('permission:moyn-transp-edit')->only(['edit', 'update']);
    $this->middleware('permission:moyn-transp-delete')->only('destroy');
}

    public function index(Request $request)
    {
        $query = MoynTrans::with(['poidsTarif', 'coliers']); // Charger aussi coliers

        if ($search = $request->input('search')) {
            $query->where('matricule', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhereHas('poidsTarif', function ($q) use ($search) {
                      $q->where('ville', 'like', "%{$search}%")
                        ->orWhere('prix', 'like', "%{$search}%");
                  });
        }

        $moynTrans = $query->paginate(3);

        return view('moyn_transp.index', compact('moynTrans'));
    }

    public function create()
    {
        $poidsTarifs = PoidsTarif::all();
        return view('moyn_transp.create', compact('poidsTarifs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|string|max:50|unique:moyn_transps,matricule',
            'id_poid_taraifs' => 'required|exists:poid_taraifs,id',
            'type' => 'required|string|max:100',
        ]);

        MoynTrans::create($request->all());

        return redirect()->route('moyn_transps.index')->with('success', 'Moyen de transport ajouté.');
    }

    public function show(MoynTrans $moynTransp)
    {
        return view('moyn_transp.show', compact('moynTransp'));
    }

    public function edit(MoynTrans $moynTransp)
    {
        $poidsTarifs = PoidsTarif::all();
        return view('moyn_transp.edit', compact('moynTransp', 'poidsTarifs'));
    }

    public function update(Request $request, MoynTrans $moynTransp)
    {
        $request->validate([
            'matricule' => 'required|string|max:50|unique:moyn_transps,matricule,' . $moynTransp->id,
            'id_poid_taraifs' => 'required|exists:poid_taraifs,id',
            'type' => 'required|string|max:100',
        ]);

        $moynTransp->update($request->all());

        return redirect()->route('moyn_transps.index')->with('success', 'Moyen de transport modifié.');
    }

    public function destroy(MoynTrans $moynTransp)
    {
        $moynTransp->delete();
        return redirect()->route('moyn_transps.index')->with('success', 'Moyen de transport supprimé.');
    }
}
