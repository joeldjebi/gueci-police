<?php

namespace App\Http\Controllers;

use App\Models\RdvPromoteur;
use App\Models\PrefectureDePolice;
use App\Models\Promoteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RdvPromoteurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['menu'] = 'rdv_promoteurs';
        $data['title'] = 'Rendez-vous promoteurs';
        $data['user'] = Auth::user();

        $query = RdvPromoteur::with(['prefecture', 'promoteur', 'createdBy']);

        // Filtres
        if ($request->has('prefecture_id') && $request->prefecture_id != '') {
            $query->where('prefecture_de_police_id', $request->prefecture_id);
        }

        if ($request->has('promoteur_id') && $request->promoteur_id != '') {
            $query->where('promoteur_id', $request->promoteur_id);
        }

        if ($request->has('date_debut') && $request->date_debut != '') {
            $query->where('date_et_heure', '>=', $request->date_debut);
        }

        if ($request->has('date_fin') && $request->date_fin != '') {
            $query->where('date_et_heure', '<=', $request->date_fin);
        }

        $perPage = $request->input('per_page', 10);
        if ($perPage === 'all') {
            $data['rdv_promoteurs'] = $query->latest()->get();
        } else {
            $data['rdv_promoteurs'] = $query->latest()->paginate($perPage)->withQueryString();
        }

        $data['prefectures'] = PrefectureDePolice::orderBy('nom')->get();
        $data['promoteurs'] = Promoteur::orderBy('nom')->get();
        $data['filters'] = $request->all();

        return view('rdv-promoteurs.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['menu'] = 'rdv_promoteurs';
        $data['title'] = 'Nouveau rendez-vous promoteur';
        $data['prefectures'] = PrefectureDePolice::orderBy('nom')->get();
        $data['promoteurs'] = Promoteur::orderBy('nom')->get();

        return view('rdv-promoteurs.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour effectuer cette action.');
        }

        $request->validate([
            'prefecture_de_police_id' => 'required|exists:prefecture_de_polices,id',
            'promoteur_id' => 'required|exists:promoteurs,id',
            'date_et_heure' => 'required|string|max:50',
            'description' => 'required|string',
            'fichier' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:2048'
        ]);

        $data = $request->only([
            'prefecture_de_police_id',
            'promoteur_id',
            'date_et_heure',
            'description'
        ]);

        $data['created_by'] = Auth::id();

        // Gestion du fichier
        if ($request->hasFile('fichier')) {
            $file = $request->file('fichier');
            $extension = $file->getClientOriginalExtension();
            $filename = 'rdv_promoteur_' . time() . '_' . Str::random(10) . '.' . $extension;

            $path = $file->storeAs('rdv_promoteurs', $filename, 'public');
            $data['fichier'] = $path;
        }

        RdvPromoteur::create($data);

        return redirect()->route('rdv-promoteurs.index')
            ->with('success', 'Rendez-vous promoteur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(RdvPromoteur $rdvPromoteur)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['menu'] = 'rdv_promoteurs';
        $data['title'] = 'Détails du rendez-vous promoteur';
        $data['rdv_promoteur'] = $rdvPromoteur->load(['prefecture', 'promoteur', 'createdBy']);

        return view('rdv-promoteurs.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RdvPromoteur $rdvPromoteur)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['menu'] = 'rdv_promoteurs';
        $data['title'] = 'Modifier le rendez-vous promoteur';
        $data['rdv_promoteur'] = $rdvPromoteur;
        $data['prefectures'] = PrefectureDePolice::orderBy('nom')->get();
        $data['promoteurs'] = Promoteur::orderBy('nom')->get();

        return view('rdv-promoteurs.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RdvPromoteur $rdvPromoteur)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour effectuer cette action.');
        }

        $request->validate([
            'prefecture_de_police_id' => 'required|exists:prefecture_de_polices,id',
            'promoteur_id' => 'required|exists:promoteurs,id',
            'date_et_heure' => 'required|string|max:50',
            'description' => 'required|string',
            'fichier' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:2048'
        ]);

        $data = $request->only([
            'prefecture_de_police_id',
            'promoteur_id',
            'date_et_heure',
            'description'
        ]);

        // Gestion du fichier
        if ($request->hasFile('fichier')) {
            // Supprimer l'ancien fichier
            if ($rdvPromoteur->fichier && Storage::disk('public')->exists($rdvPromoteur->fichier)) {
                Storage::disk('public')->delete($rdvPromoteur->fichier);
            }

            $file = $request->file('fichier');
            $extension = $file->getClientOriginalExtension();
            $filename = 'rdv_promoteur_' . time() . '_' . Str::random(10) . '.' . $extension;

            $path = $file->storeAs('rdv_promoteurs', $filename, 'public');
            $data['fichier'] = $path;
        }

        $rdvPromoteur->update($data);

        return redirect()->route('rdv-promoteurs.index')
            ->with('success', 'Rendez-vous promoteur modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RdvPromoteur $rdvPromoteur)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour effectuer cette action.');
        }

        // Supprimer le fichier associé
        if ($rdvPromoteur->fichier && Storage::disk('public')->exists($rdvPromoteur->fichier)) {
            Storage::disk('public')->delete($rdvPromoteur->fichier);
        }

        $rdvPromoteur->delete();

        return redirect()->route('rdv-promoteurs.index')
            ->with('success', 'Rendez-vous promoteur supprimé avec succès.');
    }
}
