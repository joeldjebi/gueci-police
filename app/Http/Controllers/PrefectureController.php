<?php

namespace App\Http\Controllers;

use App\Models\PrefectureDePolice;
use App\Models\Police;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\AuthTrait;

class PrefectureController extends Controller
{
    use AuthTrait;

    /**
     * Affiche la liste des préfectures
     */
    public function index()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Préfectures de Police';
        $data['menu'] = 'prefectures';
        $data['user'] = Auth::user();

        $query = PrefectureDePolice::query();

        if (request('search')) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . request('search') . '%')
                  ->orWhere('email', 'like', '%' . request('search') . '%')
                  ->orWhere('mobile', 'like', '%' . request('search') . '%');
            });
        }

        if (request('status') !== null) {
            $query->where('status', (int)request('status'));
        }

        $data['prefectures'] = $query->latest()->paginate(10);

        return view('prefectures.index', $data);
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Nouvelle Préfecture';
        $data['menu'] = 'prefectures';
        $data['user'] = Auth::user();
        $data['polices'] = Police::where('role', 1)->get(); // Liste des administrateurs

        return view('prefectures.create', $data);
    }

    /**
     * Enregistre une nouvelle préfecture
     */
    public function store(Request $request)
    {
        $this->checkAuthAndRole();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:prefecture_de_polices',
            'mobile' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'police_id' => 'required|exists:police,id',
            'status' => 'required|in:0,1',
        ]);

        PrefectureDePolice::create($request->all());

        return redirect()->route('prefectures.index')
            ->with('success', 'Préfecture créée avec succès.');
    }

    /**
     * Affiche les détails d'une préfecture
     */
    public function show(PrefectureDePolice $prefecture)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Détails de la Préfecture';
        $data['menu'] = 'prefectures';
        $data['user'] = Auth::user();
        $data['prefecture'] = $prefecture->load('police');

        return view('prefectures.show', $data);
    }

    /**
     * Affiche le formulaire de modification
     */
    public function edit(PrefectureDePolice $prefecture)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Modifier la Préfecture';
        $data['menu'] = 'prefectures';
        $data['user'] = Auth::user();
        $data['prefecture'] = $prefecture;
        $data['polices'] = Police::where('role', 1)->get();

        return view('prefectures.edit', $data);
    }

    /**
     * Met à jour une préfecture
     */
    public function update(Request $request, PrefectureDePolice $prefecture)
    {
        $this->checkAuthAndRole();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:prefecture_de_polices,email,' . $prefecture->id,
            'mobile' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'police_id' => 'required|exists:police,id',
            'status' => 'required|in:0,1',
        ]);

        $prefecture->update($request->all());

        return redirect()->route('prefectures.index')
            ->with('success', 'Préfecture mise à jour avec succès.');
    }

    /**
     * Supprime une préfecture
     */
    public function destroy(PrefectureDePolice $prefecture)
    {
        $this->checkAuthAndRole();

        // Vérifier s'il y a des policiers associés
        if ($prefecture->police()->count() > 0) {
            return redirect()->route('prefectures.index')
                ->with('error', 'Impossible de supprimer cette préfecture car elle contient des policiers.');
        }

        $prefecture->delete();

        return redirect()->route('prefectures.index')
            ->with('success', 'Préfecture supprimée avec succès.');
    }
}
