<?php

namespace App\Http\Controllers;

use App\Traits\AuthTrait;
use App\Models\Documentation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DocumentationController extends Controller
{
    use AuthTrait;

    // use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->checkAuthAndRole();

        $data['menu'] = 'documentation';
        $data['title'] = 'Liste des documentations';
        $data['user'] = Auth::user();

        $query = Documentation::latest();

        if (request('search')) {
            $query->where('titre', 'like', '%' . request('search') . '%');
        }

        if (request('categorie')) {
            $query->where('categorie', request('categorie'));
        }

        $data['documentations'] = $query->paginate(10);
        return view('documentations.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['titre'] = 'Créer une documentation';
        $data['menu'] = 'documentation';
        $data['user'] = Auth::user();
        $data['default_contenu'] = "1 COPIE DU RCCM\n1 COPIE DE LA DFE\n1 COPIE DES STATUTS\n1 COPIE DE LA PUBLICATION DE L'ANNONCE LÉGALE\n1 COPIE DE L'IMMATRICULATION A LA CNPS\n1 COPIE DU RIB OU COPIE D'UN CHEQUE\n1 COPIE DE LA CNI OU RÉCÉPISSÉ DU REPRESENTANT LEGAL\n*NUMEROS DE TELEPHONE\n*NUMERO WHATSAPP\n*E-MAIL\n1 COPIE CARTE CMU OU RÉCÉPISSÉ REPRESENTANT LEGAL\n1 CERTIFICAT DE RESIDENCE DU REPRESENTANT LEGAL\n1 PHOTO D'IDENTITÉ DU REPRESENTANT LEGAL\n1 CASIER JUDICIAIRE DU REPRESENTANT LEGAL";
        return view('documentations.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'email_doc' => 'required|email',
            'numeros_telephone' => 'required|string',
            'numero_whatsapp' => 'required|string',
            'copie_rccm' => 'required|file',
            'copie_dfe' => 'required|file',
            'copie_statuts' => 'required|file',
            'copie_annonce_legale' => 'required|file',
            'copie_cnps' => 'required|file',
            'copie_rib' => 'required|file',
            'copie_cni_representant' => 'required|file',
            'copie_cmu' => 'required|file',
            'certificat_residence' => 'required|file',
            'photo_identite' => 'required|file',
            'casier_judiciaire' => 'required|file',
        ]);

        $contenu = [
            'email_doc' => $request->email_doc,
            'numeros_telephone' => $request->numeros_telephone,
            'numero_whatsapp' => $request->numero_whatsapp,
        ];

        // Liste des champs fichiers
        $fichiers = [
            'copie_rccm', 'copie_dfe', 'copie_statuts', 'copie_annonce_legale', 'copie_cnps', 'copie_rib',
            'copie_cni_representant', 'copie_cmu', 'certificat_residence', 'photo_identite', 'casier_judiciaire'
        ];
        foreach ($fichiers as $champ) {
            if ($request->hasFile($champ)) {
                $path = $request->file($champ)->store('documentations', 'public');
                $contenu[$champ] = $path;
            }
        }

        Documentation::create([
            'promoteur_id' => Auth::id(),
            'titre' => $request->titre,
            'contenu' => json_encode($contenu),
        ]);

        return redirect()->route('documentations.index')->with('success', 'Documentation créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Documentation $documentation)
    {
        $data['menu'] = 'documentation';
        $data['title'] = 'Détails de la documentation';
        $data['user'] = Auth::user();
        $data['documentation'] = $documentation;
        return view('documentations.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Documentation $documentation)
    {
        $data['menu'] = 'documentation';
        $data['title'] = 'Modifier la documentation';
        $data['user'] = Auth::user();
        $data['documentation'] = $documentation;
        return view('documentations.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Documentation $documentation)
    {
        $data['titre'] = 'Modifier la documentation';
        $data['menu'] = 'documentation';
        $this->authorize('update', $documentation);
        $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
        ]);
        $documentation->update($request->only(['titre', 'contenu']));
        return redirect()->route('documentations.index')->with('success', 'Documentation mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Documentation $documentation)
    {
        $data['titre'] = 'Supprimer la documentation';
        $data['menu'] = 'documentation';
        $this->authorize('delete', $documentation);
        $documentation->delete();
        return redirect()->route('documentations.index')->with('success', 'Documentation supprimée avec succès.');
    }
}
