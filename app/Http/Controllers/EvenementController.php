<?php

namespace App\Http\Controllers;

use App\Traits\CheckRole;
use App\Models\Evenement;
use App\Models\Ville;
use App\Models\Commune;
use App\Models\Categorie_evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvenementController extends Controller
{
    use CheckRole;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['menu'] = 'evenements';
        $data['title'] = 'Liste des événements';
        $data['user'] = Auth::user();

        $data['evenements'] = Evenement::orderBy('id', 'desc')
            ->with(['ville', 'commune', 'categorie_evenement', 'promoteur'])
            ->latest()
            ->paginate(10);
        $data['categories'] = Categorie_evenement::all();
        $data['villes'] = Ville::all();
        $data['communes'] = Commune::all();

        $query = Evenement::latest();

        if (request('search')) {
            $query->where('titre', 'like', '%' . request('search') . '%');
        }

        if (request('status') !== null) {
            $query->where('status', request('status'));
        }

        $data['evenements'] = $query->paginate(10);
        return view('evenements.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['menu'] = 'evenements';
        $data['title'] = 'Nouvel événement';

        $data['user'] = Auth::user();

        $data['villes'] = Ville::all();
        $data['communes'] = collect(); // Collection vide initialement
        $data['categories'] = Categorie_evenement::all();

        return view('evenements.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $request->validate([
            'ville_id' => 'required|exists:villes,id',
            'commune_id' => 'required|exists:communes,id',
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'lieu' => 'required|string|max:255',
            'date' => 'required|date',
            'heure' => 'required',
            'categorie_evenement_id' => 'required|exists:categorie_evenements,id',
        ]);

        $evenement = new Evenement($request->all());
        $evenement->promoteur_id = Auth::id();
        $evenement->status = 1;
        $evenement->save();

        return redirect()->route('evenements.index')
            ->with('success', 'Événement créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Evenement $evenement)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['menu'] = 'evenements';
        $data['title'] = 'Détails de l\'événement';
        $data['user'] = Auth::user();

        // if ($evenement->promoteur_id !== Auth::id()) {
        //     abort(403, 'Accès non autorisé');
        // }
        $data['evenement'] = $evenement;
        return view('evenements.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Evenement $evenement)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['menu'] = 'evenements';
        $data['title'] = 'Modifier l\'événement';

        $data['user'] = Auth::user();

        // if ($evenement->promoteur_id !== Auth::id()) {
        //     abort(403, 'Accès non autorisé');
        // }
        $villes = Ville::all();
        $communes = Commune::all();
        $data['evenement'] = $evenement;
        $data['villes'] = $villes;
        $data['communes'] = $communes;

        return view('evenements.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Evenement $evenement)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $request->validate([
            'ville_id' => 'required|exists:villes,id',
            'commune_id' => 'required|exists:communes,id',
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'lieu' => 'required|string|max:255',
            'date' => 'required|date',
            'heure' => 'required',
        ]);

        $evenement->update($request->all());

        return redirect()->route('evenements.index')
            ->with('success', 'Événement mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Evenement $evenement)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $evenement->delete();

        return redirect()->route('evenements.index')
            ->with('success', 'Événement supprimé avec succès.');
    }

    /**
     * Activer ou désactiver un événement
     */
    public function toggleStatus(Evenement $evenement)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['user'] = Auth::user();

        $data['menu'] = 'evenements';
        $data['title'] = 'Modifier le statut de l\'événement';
        $data['user'] = Auth::user();
        $data['evenement'] = $evenement;

        $data['categories'] = Categorie_evenement::all();

        $evenement->status = !$evenement->status;
        $evenement->save();

        $message = $evenement->status ? 'Événement activé avec succès' : 'Événement désactivé avec succès';
        return redirect()->route('evenements.index', $data)->with('success', $message);
    }
}