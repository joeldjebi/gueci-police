<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Police;
use App\Models\PrefectureDePolice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Traits\AuthTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Http;
use Session;

class UserController extends Controller
{
    use AuthTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Utilisateurs';
        $data['menu'] = 'users';
        $data['user'] = Auth::user();

        $query = Police::query();

        if (request('search')) {
            $query->where(function($q) {
                $q->where('nom', 'like', '%' . request('search') . '%')
                  ->orWhere('prenoms', 'like', '%' . request('search') . '%')
                  ->orWhere('email', 'like', '%' . request('search') . '%');
            });
        }

        if (request('role')) {
            $query->where('role', request('role'));
        }

        if (request('status') !== null) {
            $query->where('status', (int)request('status'));
        }

        $data['users'] = $query->where('role' ,'!=', 1)->latest()->paginate(10);

        return view('users.index', $data);
    }

    public function create()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Nouvel Utilisateur';
        $data['menu'] = 'users';
        $data['user'] = Auth::user();

        return view('users.create', $data);
    }

    public function store(Request $request)
    {
        $this->checkAuthAndRole();

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:police',
            'mobile' => 'required|string|max:255',
            'role' => 'required|in:1,2,3',
        ]);

        // Générer un mot de passe aléatoire de 8 caractères
        $password = '12345678';//Str::random(8);

        try {
            $user = Police::create([
                'nom' => $request->nom,
                'prenoms' => $request->prenoms,
                'email' => $request->email,
                'mobile' => '225'.$request->mobile,
                'role' => $request->role,
                'password' => Hash::make($password),
                'status' => 1,
                'created_by' => Auth::id()
            ]);

            // Envoyer un SMS avec les accès
            $message = "Bonjour " . $user->prenoms . " " . $user->nom . ",\n";
            $message .= "Votre compte a été créé avec succès.\n";
            $message .= "Mobile: " . $user->mobile . "\n";
            $message .= "Mot de passe: " . $password . "\n";
            $message .= "Vous pouvez vous connecter sur le portail de la police.";

            $smsResponse = $this->sendSms($user->mobile, $message);

            if ($smsResponse['status'] == 200) {
                return redirect()->route('users.index')
                    ->with('success', 'Utilisateur créé avec succès. Les accès ont été envoyés par SMS.');
            } else {
                return redirect()->route('users.index')
                    ->with('warning', 'Utilisateur créé avec succès mais l\'envoi du SMS a échoué. Veuillez communiquer manuellement les accès.');
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la création de l\'utilisateur.')
                ->withInput();
        }
    }

    public function show(Police $user)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Détails de l\'Utilisateur';
        $data['menu'] = 'users';
        $data['user'] = Auth::user();
        $data['police'] = $user;

        return view('users.show', $data);
    }

    public function edit(Police $user)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Modifier l\'Utilisateur';
        $data['menu'] = 'users';
        $data['user'] = Auth::user();
        $data['police'] = $user;

        return view('users.edit', $data);
    }

    public function update(Request $request, Police $user)
    {
        $this->checkAuthAndRole();

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:police,email,' . $user->id,
            'mobile' => 'required|string|max:255',
            'role' => 'required|in:1,2,3',
            'status' => 'required|in:0,1',
        ]);

        $user->update([
            'nom' => $request->nom,
            'prenoms' => $request->prenoms,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'role' => $request->role,
            'status' => $request->status
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(Police $user)
    {
        $this->checkAuthAndRole();

        if ($user->id === Auth::id()) {
            return redirect()->route('users.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function rapporteurs()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Rapporteurs';
        $data['menu'] = 'rapporteurs';
        $data['user'] = Auth::user();
        $data['users'] = Police::where('role', 2)->paginate(10);
        return view('users.rapporteurs', $data);
    }

    public function experts()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Experts';
        $data['menu'] = 'experts';
        $data['user'] = Auth::user();
        $data['users'] = Police::where('role', 3)->paginate(10);
        return view('users.experts', $data);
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
}