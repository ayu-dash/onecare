<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('login', [
            'title' => 'Login',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $email = Str::lower(trim($credentials['email']));

        $authenticated = Auth::attempt([
            'email' => $email,
            'password' => $credentials['password'],
        ], $request->boolean('remember'));

        if (! $authenticated) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        $user = $request->user();

        // Tolak akun dinonaktifkan. Kredensial sudah terverifikasi di sini,
        // jadi informasi ini tidak bocor ke pihak yang tidak berhak.
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Akun telah dinonaktifkan.',
                ])
                ->onlyInput('email');
        }

        // Mencegah session fixation.
        $request->session()->regenerate();

        // Redirect berdasarkan role dari database.
        $destination = match ($user->role) {
            'admin' => 'dashboard',
            'teknisi' => 'teknisi.dashboard',
            'tenant' => 'tenant.dashboard',
            default => null,
        };

        // Tolak akun dengan role yang tidak dikenal.
        if ($destination === null) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            abort(403);
        }

        return redirect()->route($destination);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Hapus session lama.
        $request->session()->invalidate();

        // Buat token CSRF baru.
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
