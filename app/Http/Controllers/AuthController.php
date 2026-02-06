<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function handleLogin(Request $request)
    {

        \Log::info('Login attempt', [
            'session_id' => session()->getId(),
            'csrf_token' => $request->session()->token(),
            'has_csrf_token' => $request->hasSession(),
        ]);
        
    try {
        $credentials = $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if (!$user->role) {
                Auth::logout();
                return back()->withErrors(['loginError' => 'Akun tidak memiliki role, hubungi admin.']);
            }

            // Simpan role ke session
            session(['user_role' => $user->role]);

            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()->intended(route('welcome'));
            } else if ($user->role === 'user') {
                return redirect()->intended(route('user.dashboard'));
            }

            return redirect()->route('login')
                ->withErrors(['loginError' => 'Role tidak dikenali.']);
        }

        return back()
            ->withErrors(['loginError' => 'Username atau password salah.'])
            ->withInput($request->except('password'));

    } catch (\Exception $e) {
        return back()
            ->withErrors(['loginError' => 'Terjadi kesalahan. Silakan coba lagi.'])
            ->withInput($request->except('password'));
    }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showRegisterForm()
    {
        return view('auth.register_user');
    }

    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Simpan ke database
        $user = User::create([
            'name' => $request->name,
            'password' => Hash::make($request->password), // Hashing password
            'role' => 'user', // Default role untuk user biasa
        ]);

        if ($user) {
            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
        } else {
            return back()->with('error', 'Registrasi gagal, coba lagi.');
        }
    }

//     public function editProfile()
// {
//     // Cek apakah user sudah login
//     if (!Auth::check()) {
//         return redirect('/login')->with('error', 'You must be logged in to access this page.');
//     }

//     return view('auth.manage', ['user' => Auth::user()]);
// }

// public function updateProfile(Request $request)
// {
//     // Cek apakah user sudah login
//     if (!Auth::check()) {
//         return redirect('/login')->with('error', 'Unauthorized action.');
//     }

//     $user = Auth::user();

//     $request->validate([
//         'name' => 'required|string|max:255',
//         'password' => 'nullable|min:6|confirmed',
//     ]);

//     $user->name = $request->name;

//     if ($request->filled('password')) {
//         $user->password = Hash::make($request->password);
//     }

//     $user->save();

//     return redirect()->route('account.edit')->with('success', 'Account updated successfully!');
// }
    // Menampilkan halaman welcome
//     public function welcome()
//     {

//     // dd(session()->all()); 
//     return view('welcome', compact('totalSertifikat', 'persentaseAktif', 'persentaseSegeraKadaluarsa', 'persentaseKadaluarsa'));
    
// }
}
