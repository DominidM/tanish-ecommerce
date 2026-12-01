<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicAuthController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to('/admin');
        }

        return view('storefront.acceso');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'log' => ['required', 'string', 'max:255'],
            'pwd' => ['required', 'string'],
        ], [
            'log.required' => 'Escribe tu usuario o correo electrónico.',
            'pwd.required' => 'Escribe tu contraseña.',
        ]);

        $login = trim((string) $credentials['log']);
        $field = str_contains($login, '@') ? 'email' : 'username';

        if (! Auth::attempt([$field => $login, 'password' => (string) $credentials['pwd']], $request->boolean('rememberme'))) {
            return back()
                ->withErrors(['log' => 'El usuario o la contraseña no son correctos.'])
                ->onlyInput('log');
        }

        $request->session()->regenerate();

        return redirect()->intended('/admin');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('storefront.home');
    }
}
