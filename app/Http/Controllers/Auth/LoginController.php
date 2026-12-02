<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->dashboardRoute());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // NPM selalu angka, sisanya dianggap email/username (mis. "admin")
        $field = ctype_digit(trim($credentials['identity'])) ? 'npm' : 'email';

        if (! Auth::attempt([$field => $credentials['identity'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'identity' => 'NPM/Email atau password salah.',
            ]);
        }

        $user = Auth::user();

        if (! $user->isApproved()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $msg = $user->isPending()
                ? 'Akun kamu masih menunggu persetujuan admin.'
                : 'Pendaftaran akun kamu ditolak. Hubungi pengurus BPH FPK.';

            throw ValidationException::withMessages(['identity' => $msg]);
        }

        $request->session()->regenerate();

        return redirect()->intended($user->dashboardRoute());
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
