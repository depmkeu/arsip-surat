<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }
    
    // menerima data login, validasi input, cek email & password
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    
        $remember = (bool) $request->boolean('remember');
    
    // cari user berdasarkan email, cocokkan password pakai hash, buat session login
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate(); // ganti session ID (hijacking) nyolong sesi login
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate(); // hapus session
        $request->session()->regenerateToken(); 

        return redirect()->route('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // membuat user baru, hash password, login otomatis
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:30', 'unique:users,nim'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'nim' => $data['nim'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'mahasiswa',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
