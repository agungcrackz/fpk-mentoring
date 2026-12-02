<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->dashboardRoute());
        }

        return view('auth.register');
    }

    public function store(Request $request)
    {
        $prodiList = config('mentoring.prodi_list');

        $data = $request->validate([
            'npm' => ['required', 'digits:8', 'unique:users,npm'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'prodi' => ['required', 'string', Rule::in($prodiList)],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        User::create($data + [
            'password' => Hash::make($data['password']),
            'role' => 'mentee',
            'status' => 'pending',
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil. Akun menunggu persetujuan admin sebelum bisa login.');
    }
}
