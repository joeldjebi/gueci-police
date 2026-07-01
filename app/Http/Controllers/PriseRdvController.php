<?php

namespace App\Http\Controllers;

use App\Models\RdvPromoteur;
use App\Models\Demande;
use App\Models\PrefectureDePolice;
use App\Models\Promoteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PriseRdvController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data['menu'] = 'prise_rdv';
        $data['title'] = 'Prise de RDV';
        $data['user'] = Auth::user();

        $query = RdvPromoteur::where('provenance', 'police')
        ->with(['prefectureDePolice', 'promoteur', 'demande.evenement']);

        // Filtres
        if ($request->filled('prefecture_id')) {
            $query->where('prefecture_de_police_id', $request->prefecture_id);
        }
        if ($request->filled('promoteur_id')) {
            $query->where('promoteur_id', $request->promoteur_id);
        }
        if ($request->filled('date_debut')) {
            $query->whereDate('date_et_heure', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_et_heure', '<=', $request->date_fin);
        }

        $data['rdvs'] = $query->latest()->paginate(10)->withQueryString();
        $data['prefectures'] = PrefectureDePolice::all();
        $data['promoteurs'] = Promoteur::all();
        $data['filters'] = $request->all();

        return view('prise-rdv.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['menu'] = 'prise_rdv';
        $data['title'] = 'Nouveau RDV';
        $data['user'] = Auth::user();
        $data['prefectures'] = PrefectureDePolice::all();
        $data['promoteurs'] = Promoteur::all();
        $data['demandes'] = Demande::with('evenement')->get();

        return view('prise-rdv.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'prefecture_de_police_id' => 'required|exists:prefecture_de_polices,id',
            'promoteur_id' => 'required|exists:promoteurs,id',
            'demande_id' => 'required|exists:demandes,id',
            'date_rdv' => 'required|date|after:today',
            'heure_rdv' => 'required',
            'description' => 'required|string|max:1000',
            'fichier' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ], [
            'prefecture_de_police_id.required' => 'La préfecture de police est requise',
            'prefecture_de_police_id.exists' => 'La préfecture sélectionnée n\'existe pas',
            'promoteur_id.required' => 'Le promoteur est requis',
            'promoteur_id.exists' => 'Le promoteur sélectionné n\'existe pas',
            'demande_id.required' => 'La demande est requise',
            'demande_id.exists' => 'La demande sélectionnée n\'existe pas',
            'date_rdv.required' => 'La date du RDV est requise',
            'date_rdv.after' => 'La date du RDV doit être postérieure à aujourd\'hui',
            'heure_rdv.required' => 'L\'heure du RDV est requise',
            'description.required' => 'La description est requise',
            'fichier.mimes' => 'Le fichier doit être au format PDF, DOC, DOCX, JPG, JPEG ou PNG',
            'fichier.max' => 'Le fichier ne doit pas dépasser 2 Mo',
        ]);

        try {
            // Combiner date et heure
            $dateEtHeure = Carbon::parse($request->date_rdv . ' ' . $request->heure_rdv);

            $data = [
                'prefecture_de_police_id' => $request->prefecture_de_police_id,
                'promoteur_id' => $request->promoteur_id,
                'demande_id' => $request->demande_id,
                'date_et_heure' => $dateEtHeure,
                'description' => $request->description,
                'created_by' => Auth::id(),
                'provenance' => 'aproci'
            ];

            // Gérer le téléchargement du fichier si fourni
            if ($request->hasFile('fichier')) {
                $fichier = $request->file('fichier');
                $data['fichier'] = $fichier->store('rdv_promoteurs', 'public');
            }

            RdvPromoteur::create($data);

            return redirect()->route('prise-rdv.index')
                ->with('success', 'Le rendez-vous a été créé avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Une erreur est survenue lors de la création du rendez-vous: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(RdvPromoteur $rdv)
    {
        $data['menu'] = 'prise_rdv';
        $data['title'] = 'Détails du RDV';
        $data['user'] = Auth::user();
        $data['rdv'] = $rdv->load(['prefectureDePolice', 'promoteur', 'demande.evenement', 'createdBy']);

        return view('prise-rdv.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RdvPromoteur $rdv)
    {
        $data['menu'] = 'prise_rdv';
        $data['title'] = 'Modifier le RDV';
        $data['user'] = Auth::user();
        $data['rdv'] = $rdv;
        $data['prefectures'] = PrefectureDePolice::all();
        $data['promoteurs'] = Promoteur::all();
        $data['demandes'] = Demande::with('evenement')->get();

        return view('prise-rdv.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RdvPromoteur $rdv)
    {
        $request->validate([
            'prefecture_de_police_id' => 'required|exists:prefecture_de_polices,id',
            'promoteur_id' => 'required|exists:promoteurs,id',
            'demande_id' => 'required|exists:demandes,id',
            'date_rdv' => 'required|date',
            'heure_rdv' => 'required',
            'description' => 'required|string|max:1000',
            'fichier' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        try {
            // Combiner date et heure
            $dateEtHeure = Carbon::parse($request->date_rdv . ' ' . $request->heure_rdv);

            $data = [
                'prefecture_de_police_id' => $request->prefecture_de_police_id,
                'promoteur_id' => $request->promoteur_id,
                'demande_id' => $request->demande_id,
                'date_et_heure' => $dateEtHeure,
                'description' => $request->description,
            ];

            // Gérer le nouveau fichier si fourni
            if ($request->hasFile('fichier')) {
                // Supprimer l'ancien fichier
                if ($rdv->fichier) {
                    Storage::disk('public')->delete($rdv->fichier);
                }
                // Télécharger le nouveau fichier
                $fichier = $request->file('fichier');
                $data['fichier'] = $fichier->store('rdv_promoteurs', 'public');
            }

            $rdv->update($data);

            return redirect()->route('prise-rdv.index')
                ->with('success', 'Le rendez-vous a été mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Une erreur est survenue lors de la mise à jour du rendez-vous: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RdvPromoteur $rdv)
    {
        try {
            // Supprimer le fichier associé
            if ($rdv->fichier) {
                Storage::disk('public')->delete($rdv->fichier);
            }

            $rdv->delete();

            return redirect()->route('prise-rdv.index')
                ->with('success', 'Le rendez-vous a été supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', 'Une erreur est survenue lors de la suppression du rendez-vous: ' . $e->getMessage());
        }
    }
}