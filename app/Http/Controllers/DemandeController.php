<?php

namespace App\Http\Controllers;

use App\Models\Police;
use App\Models\Notification;
use App\Models\Demande;
use App\Models\Visa;
use App\Models\Billetterie;
use App\Models\Evenement;
use App\Models\Paiement;
use App\Models\Promoteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Traits\CheckRole;

class DemandeController extends Controller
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

        $data['menu'] = 'demandes';
        $data['title'] = 'Liste des demandes';
        $data['user'] = Auth::user();
        $query = Demande::with(['evenement']);

        // Filtre par statut
        if ($request->has('statut') && $request->statut != '') {
            $query->where('statut', $request->statut);
        }

        // Filtre par date de création
        if ($request->has('date_debut') && $request->date_debut != '') {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }
        if ($request->has('date_fin') && $request->date_fin != '') {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        // Filtre par recherche
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('evenement', function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%");
            });
        }

        $data['demandes'] = $query->latest()->paginate(10)->withQueryString();
        $data['filters'] = $request->all();

        return view('demandes.index', $data);
    }

    /**
     * Envoie un SMS
     */
    private function sendSms($to, $message, $senderId = 'TOOauto')
    {
        $url = "http://jaimeboutik.com/API/?action=compose";
        $params = [
            'username' => 'tooauto',
            'api_key' => '059c00197bc410ccc377b9c68aaef51d:H7Jy5xiF3YvYSSopBdf0B6PiMYEcjLRT',
            'sender' => $senderId,
            'to' => $to,
            'message' => $message,
            'mms' => 0,
            'unicode' => 0,
            'media' => '',
        ];

        $response = Http::get($url, $params);

        return [
            'status' => $response->status(),
            'body' => $response->body(),
            'json' => $response->json(),
        ];
    }

    /**
     * Envoie un email via Mailjet
     */
    public function sendEmail($message, $email, $names)
    {
        $url = env('URL_API');

        $data = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => env('SENDER_EMAIL'),
                        'Name' => 'APROCI'
                    ],
                    'To' => [
                        [
                            'Email' => $email,
                            'Name' => $names
                        ]
                    ],
                    'Subject' => 'APROCI - Demande de participation',
                    'TextPart' => 'APROCI - Demande de participation',
                    'HTMLPart' => $message
                ]
            ]
        ];

        $headers = [
            'Content-Type: application/json'
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_USERPWD, env('MJ_APIKEY_PUBLIC') . ':' . env('MJ_APIKEY_PRIVATE'));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            \Log::error('Email sending failed: ' . curl_error($ch)); // Log l'erreur
        }

        curl_close($ch);
    }

    /**
     * Crée une notification pour une demande
     */
    public function createNotification(Request $request, Demande $demande)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,valide_police,refuse',
            'motif_refus' => 'required_if:statut,refuse'
        ]);

        $police = Police::where('id', Auth::id())->first();
        if (!$police) {
            return back()->withErrors([
                'mobile' => 'Vous n\'avez pas de compte Police'
            ])->withInput();
        }

        $notification = Notification::create([
            'promoteur_id' => $demande->promoteur_id,
            'evenement_id' => $demande->evenement_id,
            'demande_id' => $demande->id,
            'statut' => $request->statut,
            'user_id' => Auth::id(),
            'refuse_par' => $police->nom.' '.$police->prenom,
            'motif_refus' => $request->motif_refus
        ]);

        // Récupérer le promoteur pour envoyer le SMS et l'email
        $promoteur = Promoteur::find($demande->promoteur_id);
        if ($promoteur) {

            $demande = Demande::find($demande->id);
            $evenement = Evenement::find($demande->evenement_id);
            if($evenement && $demande){
                $demande->statut_police = $request->statut;
                $demande->statut_validate = Auth::id();
                $demande->refuse_par = $police->nom.' '.$police->prenom;
                $demande->motif_refus_police = $request->motif_refus;
                $demande->save();
            }

            // Préparer le message selon le statut
            $message = "APROCI - Votre demande pour l'événement '{$demande->evenement->titre}' a été ";
            $emailMessage = "";

            switch ($request->statut) {
                case 'valide_police':
                    $message .= "validée par Police.";
                    $emailMessage = "
                        <h3>Demande validée</h3>
                        <p>Votre demande pour l'événement <strong>{$demande->evenement->titre}</strong> a été validée par POLICE.</p>
                        <p>Vous pouvez maintenant procéder aux étapes suivantes de votre événement.</p>
                        <p>Cordialement,<br>L'équipe APROCI</p>
                    ";
                    break;
                case 'refuse':
                    $message .= "refusée. Consultez votre email pour plus de détails.";
                    $emailMessage = "
                        <h3>Demande refusée</h3>
                        <p>Votre demande pour l'événement <strong>{$demande->evenement->titre}</strong> a été refusée.</p>
                        <p><strong>Motif du refus :</strong><br>{$request->motif_refus}</p>
                        <p>Vous pouvez soumettre une nouvelle demande en tenant compte des remarques ci-dessus.</p>
                        <p>Cordialement,<br>L'équipe APROCI</p>
                    ";
                    break;
                default:
                    $message .= "mise à jour. Nouveau statut: {$request->statut}";
                    $emailMessage = "
                        <h3>Mise à jour de votre demande</h3>
                        <p>Votre demande pour l'événement <strong>{$demande->evenement->titre}</strong> a été mise à jour.</p>
                        <p><strong>Nouveau statut :</strong> {$request->statut}</p>
                        <p>Cordialement,<br>L'équipe APROCI</p>
                    ";
            }

            $mobile = '+'.$promoteur->mobile;

            // Envoyer le SMS
            $this->sendSms($mobile, $message);

            // Envoyer l'email
            if ($promoteur->email) {
                $this->sendEmail(
                    $emailMessage,
                    $promoteur->email,
                    $promoteur->nom . ' ' . $promoteur->prenom
                );
            }
        }

        return redirect()->route('demandes.index')
            ->with('success', 'Notification créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Demande $demande)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, [1, 2, 3])) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        $data['menu'] = 'demandes';
        $data['title'] = 'Détails de la demande';
        $data['user'] = Auth::user();

        $data['demande'] = $demande;

        return view('demandes.show', $data);
    }

    /**
     * Récupère toutes les billetteries actives (statut = 1)
     */
    public function getBilletteries()
    {
        $billetteries = Billetterie::where('statut', 1)->get();
        return $billetteries;
    }
}