<?php

namespace App\Http\Controllers;

use App\Models\Livraison;
use App\Models\User;
use App\Models\MoynTrans;
use Illuminate\Http\Request;

class LivraisonController extends Controller
{

    // Exemple dans un contrôleur
public function __construct()
{
    $this->middleware('permission:livraison-list')->only('index');
    $this->middleware('permission:livraison-show')->only('show');
    $this->middleware('permission:livraison-create')->only(['create', 'store']);
    $this->middleware('permission:livraison-edit')->only(['edit', 'update']);
    $this->middleware('permission:livraison-delete')->only('destroy');
}

    /*public function index()
    {
       $livraisons = Livraison::with(['user', 'moyn_transp'])->get();
       return view('livraison\index', compact('livraisons'));

    }
*/

public function index(Request $request)
{
    $query = Livraison::with(['user', 'moyn_transp']);

    // Si l'utilisateur est un livreur, il ne voit que ses livraisons
    if (auth()->user()->hasRole('Livreur')) {
        $query->where('id_user', auth()->id());
    }

    // Recherche par nom utilisateur ou matricule véhicule
    if ($search = $request->input('search')) {
        $query->where(function ($q) use ($search) {
            $q->whereHas('user', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })
              ->orWhereHas('moyn_transp', function ($q2) use ($search) {
                    $q2->where('matricule', 'like', "%{$search}%")
                       ->orWhere('type', 'like', "%{$search}%");
              });
        });
    }

    $livraisons = $query->paginate(10);

    return view('livraison.index', compact('livraisons'));
}


   public function create()
{
    $users = User::role('Livreur')->get(); // Ne récupère que les livreurs
    $moynTrans = MoynTrans::all();
    return view('livraison\create', compact('users', 'moynTrans'));
}


    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_moyn_transps' => 'required|exists:moyn_transps,id',
        ]);

        Livraison::create($request->all());

        return redirect()->route('livraisons.index')->with('success', 'Livraison ajoutée avec succès.');
    }

    public function show(Livraison $livraison)
    {
        return view('livraison\show', compact('livraison'));
    }

    public function edit(Livraison $livraison)
    {   $users = User::role('livreur')->get();
       
        $moynTrans = MoynTrans::all();
        return view('livraison\edit', compact('livraison', 'users', 'moynTrans'));
    }

    public function update(Request $request, Livraison $livraison)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_moyn_transps' => 'required|exists:moyn_transps,id',
        ]);

        $livraison->update($request->all());

        return redirect()->route('livraisons.index')->with('success', 'Livraison modifiée.');
    }

    public function destroy(Livraison $livraison)
    {
        $livraison->delete();
        return redirect()->route('livraisons.index')->with('success', 'Livraison supprimée.');
    }
}
