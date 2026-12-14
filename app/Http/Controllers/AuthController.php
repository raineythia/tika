<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            if ($role === 'admin_prodi') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'dosen_wali') {
                return redirect()->route('dosen.dashboard');
            }

            return redirect()->route('mahasiswa.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
// memeriksa kecocokan email dan password dan mengarahkan pengguna ke halaman dashboard sesuai perannya masing-masing