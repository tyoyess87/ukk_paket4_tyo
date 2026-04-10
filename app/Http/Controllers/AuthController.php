<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->isAdmin() ? '/admin/dashboard' : '/siswa/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect('/admin/dashboard')->with('success', 'Selamat datang, Admin!');
            }
            return redirect('/siswa/dashboard')->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->isAdmin() ? '/admin/dashboard' : '/siswa/dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'kelas' => 'required|string|max:50',
        ]);

        $lastUser = User::where('role', 'siswa')->orderBy('id', 'desc')->first();
        $nextNumber = $lastUser ? (intval(substr($lastUser->no_anggota ?? 'ANG000', 3)) + 1) : 1;
        $noAnggota = 'ANG' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'siswa',
            'kelas' => $request->kelas,
            'no_anggota' => $noAnggota,
        ]);

        Auth::login($user);

        return redirect('/siswa/dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah logout.');
    }
}
