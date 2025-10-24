<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
public function __construct()
{

{
    // Seuls ceux qui ont ces permissions (Admin) peuvent accéder à ces pages
    $this->middleware('permission:client-list', ['only' => ['index', 'show']]);
    $this->middleware('permission:client-create', ['only' => ['create', 'store']]);
    $this->middleware('permission:client-edit', ['only' => ['edit', 'update']]);
    $this->middleware('permission:client-delete', ['only' => ['destroy']]);



    // Autoriser uniquement l'accès aux méthodes qui listent les livraisons et coliers
    // Exemple : index, show (si tu as une méthode show pour voir un détail)
    $this->middleware('permission:livraison-list', ['only' => ['indexLivraisons', 'showLivraison']]);
    $this->middleware('permission:colier-list', ['only' => ['indexColiers', 'showColier']]);

    // Si ton controller combine plusieurs ressources (coliers + livraisons), adapte les méthodes
}




}


    //
     /*public function index()
    {
        $clients = client::all();
        return view('clients.index', compact('clients'));
    }*/
public function index(Request $request)
{
    $user = auth()->user();
    $query = Client::query();

    if ($user->hasRole('Livreur')) {
        $query->whereHas('coliers.livraison', function ($q) use ($user) {
            $q->where('id_user', $user->id);
        });
    }

    if ($search = $request->input('search')) {
        $query->where(function ($q) use ($search) {
            $q->where('nom_complet', 'like', "%{$search}%")
              ->orWhere('num_telephone', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $clients = $query->paginate(10);

    return view('clients.index', compact('clients'));
}


    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_complet' => 'required|string|max:255',
            'num_telephone' => 'required|string|max:20',
            'adresse' => 'required|string',
            'email' => 'required|email|unique:clients,email',
        ]);

        Client::create($request->all());
        return redirect()->route('clients.index')->with('success', 'Client ajouté.');
    }

    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'nom_complet' => 'required|string|max:255',
            'num_telephone' => 'required|string|max:20',
            'adresse' => 'required|string',
            'email' => 'required|email|unique:clients,email,' . $client->id,
        ]);

        $client->update($request->all());
        return redirect()->route('clients.index')->with('success', 'Client modifié.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client supprimé.');
    }
}