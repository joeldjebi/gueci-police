<?php

namespace App\Http\Controllers;

use App\Traits\CheckRole;
use App\Models\Promoteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class PromoteurController extends Controller
{
    use CheckRole;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['title'] = 'Promoteurs';
        $data['menu'] = 'promoteurs';

        $data['user'] = Auth::user();

        $query = Promoteur::query();

        if ($request->filled('nom')) {
            $query->where('nom', 'like', '%' . $request->nom . '%');
        }
        if ($request->filled('prenom')) {
            $query->where('prenom', 'like', '%' . $request->prenom . '%');
        }
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }
        if ($request->filled('mobile')) {
            $query->where('mobile', 'like', '%' . $request->mobile . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data['promoteurs'] = $query->paginate(10)->appends($request->all());
        return view('promoteurs.index', $data);
    }

    public function demandes(Request $request, $id)
    {
        $data['title'] = 'Demandes d\'autorisation';
        $data['menu'] = 'promoteurs';
        $data['user'] = Auth::user();

        $promoteur = Promoteur::findOrFail($id);
        $data['promoteur'] = $promoteur;

        // Filtres
        $demandesQuery = $promoteur->demandes();
        if ($request->filled('statut')) {
            $demandesQuery->where('statut', $request->statut);
        }
        if ($request->filled('statut_police')) {
            $demandesQuery->where('statut_police', $request->statut_police);
        }
        if ($request->filled('statut_paiement')) {
            $demandesQuery->where('statut_paiement', $request->statut_paiement);
        }
        $data['demandes'] = $demandesQuery->paginate(10)->appends($request->all());

        // Statistiques
        $allDemandes = $promoteur->demandes;
        $data['stats'] = [
            'total' => $allDemandes->count(),
            'valide' => $allDemandes->where('statut', 'valide_aproci')->count(),
            'refuse' => $allDemandes->where('statut', 'refuse')->count(),
            'attente' => $allDemandes->where('statut', 'en_attente')->count(),
            'paye' => $allDemandes->where('statut_paiement', 'success')->count(),
            'attente_paiement' => $allDemandes->where('statut_paiement', '!=', 'success')->count(),
        ];

        return view('promoteurs.demandes', $data);
    }
}
