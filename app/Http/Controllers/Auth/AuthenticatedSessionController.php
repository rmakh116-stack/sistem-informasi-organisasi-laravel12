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
        $request->authenticate();

        $request->session()->regenerate();

        // Arahkan semua role ke dashboard utama agar alur sesuai rancangan.
        $user = $request->user();
        $target = route('dashboard', absolute: false);
        try {
            $choice = trim((string) $request->input('login_as', ''));
            if ($choice !== '') {
                if (method_exists($user, 'hasRole') && ! $user->hasRole($choice)) {
                    \Illuminate\Support\Facades\Auth::guard('web')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return back()->withErrors(['login_as' => 'Akun Anda tidak memiliki role '. $choice .'.']);
                }
            }
        } catch (\Throwable $e) {
            // fallback ke dashboard jika terjadi error pengecekan role
        }

        return redirect()->intended($target);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
