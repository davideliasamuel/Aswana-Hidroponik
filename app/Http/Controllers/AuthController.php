<?php

namespace App\Http\Controllers;

use App\Models\User;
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
        $credentials = $request->validate([
            'name' => ['required', 'string'],
            'password' => ['required'],
            'role' => ['required', 'in:owner,pekerja'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'role.required' => 'Peran wajib dipilih.',
            'role.in' => 'Peran tidak valid.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))
                ->with('success', 'Berhasil masuk sebagai ' . Auth::user()->name);
        }

        return back()->withErrors([
            'name' => 'Nama, password, atau peran tidak sesuai.',
        ])->onlyInput('name', 'role');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'role' => ['required', 'in:owner,pekerja'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.unique' => 'Nama sudah terdaftar, gunakan nama lain.',
            'role.in' => 'Pilih peran Owner atau Pekerja.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat!');
    }

    public function dashboard()
    {
        $totalUsers = User::count();
        $totalOwner = User::where('role', 'owner')->count();
        $totalPekerja = User::where('role', 'pekerja')->count();

        return view('dashboard', compact('totalUsers', 'totalOwner', 'totalPekerja'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }
}