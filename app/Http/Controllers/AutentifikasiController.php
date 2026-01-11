<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pegawai;

class AutentifikasiController extends Controller
{
    public function tampilkanLogin()
    {
        if (Auth::guard('pegawai')->check()) {
            return redirect()->route('dashboard');
        }
        return view('autentikasi.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'nip' => 'required|string',
            'password' => 'required|string',
        ], [
            'nip.required' => 'NIP harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        if (Auth::guard('pegawai')->attempt($kredensial, $request->filled('ingat_saya'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang, ' . Auth::guard('pegawai')->user()->nama);
        }

        return back()->withErrors([
            'nip' => 'NIP atau password yang Anda masukkan salah.',
        ])->onlyInput('nip');
    }

    public function logout(Request $request)
    {
        Auth::guard('pegawai')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'Anda telah logout');
    }
}