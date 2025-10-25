<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        // Rate limiting pour les tentatives de connexion
        $key = 'login_attempts_' . $request->ip();
        $attempts = cache()->get($key, 0);
        
        if ($attempts >= 5) {
            return back()->withErrors([
                'email' => 'Trop de tentatives de connexion. Veuillez réessayer dans 15 minutes.',
            ])->onlyInput('email');
        }

        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|min:8|max:255',
            'g-recaptcha-response' => 'nullable|string'
        ], [
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'L\'email doit être valide',
            'email.max' => 'L\'email ne peut pas dépasser 255 caractères',
            'password.required' => 'Le mot de passe est obligatoire',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'password.max' => 'Le mot de passe ne peut pas dépasser 255 caractères'
        ]);

        // Vérification reCAPTCHA si configuré
        if (config('services.recaptcha.enabled', false)) {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            if (!$this->verifyRecaptcha($recaptchaResponse)) {
                return back()->withErrors([
                    'g-recaptcha-response' => 'Veuillez vérifier que vous n\'êtes pas un robot.',
                ])->onlyInput('email');
            }
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            // Reset des tentatives de connexion
            cache()->forget($key);
            
            // Log de la connexion réussie
            \Log::info('User login successful', [
                'user_id' => Auth::id(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            
            return redirect()->intended('/')->with('success', 'Connexion réussie !');
        }

        // Incrémenter les tentatives de connexion
        cache()->put($key, $attempts + 1, 900); // 15 minutes

        // Log de la tentative de connexion échouée
        \Log::warning('Failed login attempt', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'attempts' => $attempts + 1
        ]);

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s\-\']+$/',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|max:255|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/',
            'phone' => 'nullable|string|max:20|regex:/^[0-9\s\-\+\(\)]+$/',
            'bio' => 'nullable|string|max:500',
            'g-recaptcha-response' => 'nullable|string'
        ], [
            'name.required' => 'Le nom est obligatoire',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères',
            'name.regex' => 'Le nom ne peut contenir que des lettres, espaces, tirets et apostrophes',
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'L\'email doit être valide',
            'email.unique' => 'Cet email est déjà utilisé',
            'password.required' => 'Le mot de passe est obligatoire',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'password.max' => 'Le mot de passe ne peut pas dépasser 255 caractères',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas',
            'password.regex' => 'Le mot de passe doit contenir au moins une minuscule, une majuscule, un chiffre et un caractère spécial',
            'phone.max' => 'Le téléphone ne peut pas dépasser 20 caractères',
            'phone.regex' => 'Le format du téléphone n\'est pas valide',
            'bio.max' => 'La bio ne peut pas dépasser 500 caractères'
        ]);

        // Vérification reCAPTCHA si configuré
        if (config('services.recaptcha.enabled', false)) {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            if (!$this->verifyRecaptcha($recaptchaResponse)) {
                return back()->withErrors([
                    'g-recaptcha-response' => 'Veuillez vérifier que vous n\'êtes pas un robot.',
                ])->onlyInput('name', 'email', 'phone', 'bio');
            }
        }

        $user = User::create([
            'name' => strip_tags(trim($request->name)),
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make($request->password),
            'phone' => $request->phone ? strip_tags(trim($request->phone)) : null,
            'bio' => $request->bio ? strip_tags(trim($request->bio)) : null,
        ]);

        Auth::login($user);

        // Log de l'inscription
        \Log::info('User registration successful', [
            'user_id' => $user->id,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        return redirect('/')->with('success', 'Compte créé avec succès !');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Déconnexion réussie !');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500'
        ], [
            'name.required' => 'Le nom est obligatoire',
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'L\'email doit être valide',
            'email.unique' => 'Cet email est déjà utilisé'
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'bio']));

        return redirect()->back()->with('success', 'Profil mis à jour avec succès !');
    }

    /**
     * Vérifier le reCAPTCHA
     */
    private function verifyRecaptcha($response)
    {
        if (empty($response)) {
            return false;
        }

        $secret = config('services.recaptcha.secret_key');
        if (empty($secret)) {
            return true; // Si pas configuré, on accepte
        }

        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => $secret,
            'response' => $response,
            'remoteip' => request()->ip()
        ];

        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            ]
        ];

        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        $json = json_decode($result, true);

        return isset($json['success']) && $json['success'] === true;
    }

    /**
     * Middleware pour vérifier la session
     */
    public function checkSession(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['authenticated' => false], 401);
        }

        // Vérifier si la session est expirée
        if ($request->session()->has('last_activity')) {
            $lastActivity = $request->session()->get('last_activity');
            $timeout = config('session.lifetime', 120) * 60; // en secondes
            
            if (time() - $lastActivity > $timeout) {
                Auth::logout();
                $request->session()->invalidate();
                return response()->json(['authenticated' => false, 'expired' => true], 401);
            }
        }

        $request->session()->put('last_activity', time());
        return response()->json(['authenticated' => true]);
    }
}