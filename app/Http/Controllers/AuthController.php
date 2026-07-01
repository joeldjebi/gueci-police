<?php

namespace App\Http\Controllers;

use App\Models\Police;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Redirector;
use Session;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showlogin()
    {
        $data['title'] = 'Connexion';
        $data['menu'] = 'Connexion';

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function login(Request $request)
    {
        try {
            // Concaténer l'indicatif avec le numéro de téléphone avant la validation
            $mobile = $request->indicatif . $request->mobile;

            $validator = Validator::make($request->all(), [
                'indicatif' => ['required', 'string'],
                'mobile' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
                'password' => ['required', 'string'],
            ], [
                'indicatif.required' => 'L\'indicatif est requis',
                'mobile.required' => 'Le numéro de téléphone est requis',
                'mobile.regex' => 'Le numéro de téléphone doit contenir exactement 10 chiffres',
                'password.required' => 'Le mot de passe est requis'
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            // Vérifier si le numéro existe dans la base de données
            $police = Police::where('mobile', $mobile)->first();
            if (!$police) {
                return back()->withErrors([
                    'mobile' => 'Ce numéro de téléphone n\'existe pas'
                ])->withInput();
            }

            $credentials = [
                'mobile' => $mobile,
                'password' => $request->password
            ];

            if (!Auth::guard('police')->attempt($credentials)) {
                return back()->withErrors([
                    'password' => 'Le mot de passe est incorrect'
                ])->withInput();
            }

            if ($police->status != 1) {
                Auth::guard('police')->logout();
                return back()->withErrors([
                    'mobile' => 'Votre compte est désactivé. Veuillez contacter l\'administrateur.'
                ]);
            }

            $request->session()->regenerate();
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            \Log::error('Erreur de connexion: ' . $e->getMessage());
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la connexion: ' . $e->getMessage()
            ])->withInput();
        }
    }


    /**
     * Store a newly created resource in storage.
     */
    public function showregister()
    {
        $data['title'] = 'Inscription';
        $data['menu'] = 'Inscription';

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register', $data);
    }

    /**
     * Display the specified resource.
     */
    public function register(Request $request)
    {
        try {
            \Log::info('Tentative d\'inscription avec les données:', $request->all());

            $validator = Validator::make($request->all(), [
                'nom' => ['required', 'string', 'max:255'],
                'prenoms' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:police'],
                'indicatif' => ['required', 'string', 'in:225'],
                'mobile' => ['required', 'string', 'regex:/^[0-9]{10}$/', 'unique:police'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'password_confirmation' => ['required', 'string', 'min:8'],
                'terms' => ['required', 'accepted'],
            ], [
                'nom.required' => 'Le nom est requis',
                'prenoms.required' => 'Le prénom est requis',
                'email.required' => 'L\'email est requis',
                'email.unique' => 'Cet email est déjà utilisé',
                'indicatif.required' => 'L\'indicatif est requis',
                'indicatif.in' => 'L\'indicatif doit être +225',
                'mobile.required' => 'Le numéro de téléphone est requis',
                'mobile.regex' => 'Le numéro de téléphone doit contenir exactement 10 chiffres',
                'mobile.unique' => 'Ce numéro de téléphone est déjà utilisé',
                'password.required' => 'Le mot de passe est requis',
                'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
                'password.confirmed' => 'Les mots de passe ne correspondent pas',
                'terms.required' => 'Vous devez accepter les conditions d\'utilisation',
                'terms.accepted' => 'Vous devez accepter les conditions d\'utilisation',
            ]);

            if ($validator->fails()) {
                \Log::error('Erreur de validation:', $validator->errors()->toArray());
                return back()->withErrors($validator)->withInput();
            }

            // Concaténer l'indicatif 225 avec le numéro de téléphone
            $mobile = $request->indicatif . $request->mobile;

            $police = Police::create([
                'nom' => $request->nom,
                'prenoms' => $request->prenoms,
                'email' => $request->email,
                'mobile' => $mobile,
                'password' => Hash::make($request->password),
                'status' => 1, // Compte désactivé par défaut
                'role' => 1
            ]);

            \Log::info('Inscription réussie pour l\'utilisateur:', ['email' => $request->email, 'mobile' => $mobile]);

            return redirect()->route('login')
                ->with('success', 'Votre compte a été créé avec succès. Veuillez attendre l\'activation par l\'administrateur.');

        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'inscription:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de l\'inscription: ' . $e->getMessage()
            ])->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function update(Request $request)
    {
        try {
            $police = Auth::user();

            $validator = Validator::make($request->all(), [
                'nom' => ['required', 'string', 'max:255'],
                'prenoms' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:police,email,' . $police->id],
            ], [
                'nom.required' => 'Le nom est requis',
                'prenoms.required' => 'Le prénom est requis',
                'email.required' => 'L\'email est requis',
                'email.unique' => 'Cet email est déjà utilisé',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            $data = [
                'nom' => $request->nom,
                'prenoms' => $request->prenoms,
                'email' => $request->email,
            ];

            $police->update($data);

            return redirect()->route('profil.edit')
                ->with('success', 'Vos informations ont été mises à jour avec succès');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la mise à jour'
            ])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function logout()
    {
        try {
            Auth::logout();
            return redirect()->route('login')
                ->with('success', 'Vous avez été déconnecté avec succès');
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la déconnexion'
            ]);
        }
    }

    public function me()
    {
        try {
            $data['title'] = 'Mon profil';
            $data['menu'] = 'profil';
            $data['user'] = Auth::user();
            return view('auth.profil', $data);
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors du chargement de votre profil'
            ]);
        }
    }

    public function updatePassword(Request $request)
    {
        try {
            $police = Auth::user();

            $validator = Validator::make($request->all(), [
                'current_password' => ['required', 'string', 'min:8'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'password_confirmation' => ['required', 'string', 'min:8'],
            ], [
                'current_password.required' => 'Le mot de passe actuel est requis',
                'current_password.min' => 'Le mot de passe actuel doit contenir au moins 8 caractères',
                'password.required' => 'Le nouveau mot de passe est requis',
                'password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères',
                'password.confirmed' => 'Les mots de passe ne correspondent pas'
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            // Vérifier le mot de passe actuel
            if (!Hash::check($request->current_password, $police->password)) {
                return back()->withErrors([
                    'current_password' => 'Le mot de passe actuel est incorrect'
                ])->withInput();
            }

            // Mettre à jour le mot de passe
            $police->update([
                'password' => Hash::make($request->password)
            ]);

            return redirect()->route('profil.edit')
                ->with('success', 'Votre mot de passe a été mis à jour avec succès');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la mise à jour du mot de passe'
            ])->withInput();
        }
    }

    public function showChangePassword()
    {
        try {
            $data['title'] = 'Changer le mot de passe';
            $data['menu'] = 'profil_password';
            $data['user'] = Auth::user();
            return view('auth.change-password', $data);
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors du chargement de la page'
            ]);
        }
    }
}