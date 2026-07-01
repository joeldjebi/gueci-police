<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Validator;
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
use App\Models\Promoteur;
use App\Models\Evenement;
use App\Models\Demande;
use App\Models\Paiement;
use App\Traits\AuthTrait;

class DashboardController extends Controller
{
    use AuthTrait;

    /**
     * Display a listing of the resource.
     */
    public function dashboard()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Tableau de bord';
        $data['menu'] = 'dashboard';

        $data['user'] = Auth::user();

        // Récupérer les statistiques des statuts
        $data['statistiques'] = [
            'en_attente' => Demande::where(['statut' => 'en_attente'])->count(),
            'approuve' => Demande::where(['statut' => 'valide_aproci'])->count(),
            'refuse' => Demande::where(['statut' => 'refuse'])->count(),
            'total' => Demande::count()
        ];

        // Récupérer les statistiques des paiements
        $data['paiements'] = [
            'en_attente' => Paiement::where(['statut' => 'en_attente'])->count(),
            'success' => Paiement::where(['statut' => 'success'])->count(),
            'failed' => Paiement::where(['statut' => 'failed'])->count(),
            'total' => Paiement::count()
        ];

        // Récupérer les 10 dernières demandes
        $data['dernieres_demandes'] = Demande::with('evenement')
            ->latest()
            ->take(10)
            ->get();

        // Récupérer les 10 derniers événements
        $data['derniers_evenements'] = Evenement::latest()
            ->take(10)
            ->get();

        return view('dashboard', $data);
    }

    public function index()
    {
        $this->checkAuthAndRole();

        $data['menu'] = 'dashboard';
        $data['title'] = 'Tableau de bord';

        // Statistiques des demandes
        $data['statistiques'] = [
            'en_attente' => Demande::where('statut', 'en_attente')->count(),
            'approuve' => Demande::where('statut', 'valide_aproci')->count(),
            'refuse' => Demande::where('statut', 'refuse')->count(),
            'total' => Demande::count()
        ];

        // Dernières demandes
        $data['dernieres_demandes'] = Demande::with('evenement')
            ->latest()
            ->take(5)
            ->get();

        // Derniers événements
        $data['derniers_evenements'] = Evenement::latest()
            ->take(5)
            ->get();

        return view('dashboard', $data);
    }
}