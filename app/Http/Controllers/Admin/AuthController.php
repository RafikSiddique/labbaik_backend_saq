<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const EMAIL = 'admin@example.com';

    private const PASSWORD = 'password';

    public function showLogin(): View
    {
        return view('admin.auth.login', [
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($credentials['email'] !== self::EMAIL || $credentials['password'] !== self::PASSWORD) {
            return back()
                ->withErrors(['email' => 'Invalid admin credentials.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_portal_authenticated', true);

        return redirect()->route('admin.competitions.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_portal_authenticated');
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
