<?php

namespace App\Http\Controllers;

use App\Traits\CheckRole;
use App\Models\Visa;
use App\Models\PrefectureDePolice;
use App\Models\Police;
use App\Models\Promoteur;
use App\Models\Aproci;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class VisaController extends Controller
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

        $data['menu'] = 'visas';
        $data['title'] = 'Mes visas';
        $data['user'] = Auth::user();
        $query = Visa::with(['evenement', 'prefecture', 'promoteur', 'aproci', 'police']);

        // Filtre par numéro de visa
        if ($request->has('numero') && $request->numero != '') {
            $query->where('numero', 'like', '%' . $request->numero . '%');
        }

        // Filtre par événement
        if ($request->has('evenement_id') && $request->evenement_id != '') {
            $query->where('evenement_id', $request->evenement_id);
        }

        // Filtre par préfecture
        if ($request->has('prefecture_id') && $request->prefecture_id != '') {
            $query->where('prefecture_id', $request->prefecture_id);
        }

        // Filtre par date d'émission
        if ($request->has('date_emission_debut') && $request->date_emission_debut != '') {
            $query->whereDate('date_emission', '>=', $request->date_emission_debut);
        }
        if ($request->has('date_emission_fin') && $request->date_emission_fin != '') {
            $query->whereDate('date_emission', '<=', $request->date_emission_fin);
        }

        // Filtre par date d'expiration
        if ($request->has('date_expiration_debut') && $request->date_expiration_debut != '') {
            $query->whereDate('date_expiration', '>=', $request->date_expiration_debut);
        }
        if ($request->has('date_expiration_fin') && $request->date_expiration_fin != '') {
            $query->whereDate('date_expiration', '<=', $request->date_expiration_fin);
        }

        $perPage = $request->input('per_page', 10);
        if ($perPage === 'all') {
            $data['visas'] = $query->latest()->get();
        } else {
            $data['visas'] = $query->latest()->paginate($perPage)->withQueryString();
        }
        $data['evenements'] = Evenement::orderBy('titre')->get();
        $data['prefectures'] = PrefectureDePolice::all();
        $data['filters'] = $request->all();

        return view('visas.index', $data);
    }

    public function showHtml($id)
    {
        $visa = \App\Models\Visa::with(['promoteur'])->findOrFail($id);
        $qrCodeSvg = QrCode::format('svg')
            ->size(120)
            ->margin(2)
            ->color(13, 110, 253)
            ->generate($visa->numero);
        return view('visas.show-html', compact('visa', 'qrCodeSvg'));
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
    public function show(Visa $visa)
    {
        $data['menu'] = 'visas';
        $data['title'] = 'Détails du visa';
        $data['visa'] = $visa;
        return view('visas.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Visa $visa)
    {
        $data['menu'] = 'visas';
        $data['title'] = 'Modifier le visa';
        $data['visa'] = $visa;
        return view('visas.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Visa $visa)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Visa $visa)
    {
        //
    }

    public function pdf($id)
    {
        $visa = Visa::with(['evenement', 'promoteur', 'aproci', 'police', 'prefecture'])->findOrFail($id);
        $pdf = Pdf::loadView('visas.pdf', compact('visa'))->setPaper('a5', 'portrait');

        // Nettoyer le numéro de visa pour le nom de fichier
        $cleanNumero = preg_replace('/[\/\\\:*?"<>|]/', '_', $visa->numero);
        $filename = 'visa_' . $cleanNumero . '.pdf';

        // Si la requête vient de l'iframe (prévisualisation)
        if (request()->has('preview')) {
            return $pdf->stream($filename);
        }

        // Sinon, télécharger le PDF
        return $pdf->download($filename);
    }
}