<?php

namespace App\Http\Controllers;

use App\Traits\CheckRole;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Evenement;

class NotificationController extends Controller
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

        $data['title'] = 'Historique des notifications';
        $data['menu'] = 'notifications';
        $data['user'] = Auth::user();

        $query = Notification::query();

        // Filtres
        if ($request->filled('evenement_id')) {
            $query->where('evenement_id', $request->evenement_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        $data['notifications'] = $query->latest()->paginate(10)->withQueryString();
        $data['evenements'] = Evenement::all();
        $data['statuts'] = ['en_attente', 'valide', 'refuse'];

        return view('notifications.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Notification $notification)
    {
        $data['menu'] = 'notifications';
        $data['title'] = 'Détails de la notification';
        $data['notification'] = $notification;
        return view('notifications.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notification $notification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notification $notification)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification)
    {
        //
    }
}
