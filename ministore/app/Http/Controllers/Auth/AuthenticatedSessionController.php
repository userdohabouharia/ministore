<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Déconnecter d'abord l'utilisateur actuel s'il est connecté
        if (Auth::check()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $request->authenticate();

        // Régénérer complètement la session
        $request->session()->regenerate(true);
        $request->session()->put('last_activity', now());

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Déconnexion de l'utilisateur
        Auth::guard('web')->logout();
        
        // Invalider la session actuelle
        $request->session()->invalidate();
        
        // Régénérer le jeton CSRF
        $request->session()->regenerateToken();
        
        // Supprimer tous les cookies de session
        $cookies = $request->cookies->all();
        foreach ($cookies as $name => $value) {
            if (strpos($name, 'laravel_') === 0 || strpos($name, 'XSRF-TOKEN') !== false) {
                cookie()->queue(cookie()->forget($name));
            }
        }
        
        // Rediriger vers la page de connexion avec un paramètre pour forcer le rechargement
        return redirect('/login')->with('status', 'Vous avez été déconnecté avec succès.');
    }
}
