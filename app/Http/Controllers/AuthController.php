<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * ==================== AUTH CONTROLLER ====================
 * Controller untuk handle semua fitur autentikasi
 * 
 * Fitur:
 * 1. Login - Form dan proses login
 * 2. Register - Form dan proses registrasi user baru
 * 3. Logout - Proses logout dan hapus session
 * 4. Redirect Path - Logic redirect berbeda untuk Admin dan User biasa
 */
class AuthController extends Controller
{
    /**
     * METHOD: showLogin()
     * Fungsi: Menampilkan form login
     * Logic: Jika user sudah login, redirect ke dashboard/home
     */
    public function showLogin()
    {
        // Cek apakah user sudah login
        if (Auth::check()) {
            return redirect()->intended($this->redirectPath());
        }
        return view('auth.login');
    }

    /**
     * METHOD: showRegister()
     * Fungsi: Menampilkan form registrasi
     * Logic: Jika user sudah login, redirect ke dashboard/home
     */
    public function showRegister()
    {
        // Cek apakah user sudah login
        if (Auth::check()) {
            return redirect()->intended($this->redirectPath());
        }
        return view('auth.register');
    }

    /**
     * METHOD: login()
     * Fungsi: Memproses login user
     * 
     * Steps:
     * 1. Validasi input (email dan password wajib)
     * 2. Coba login dengan Auth::attempt()
     * 3. Jika berhasil: regenerate session dan redirect
     * 4. Jika gagal: kembali ke form dengan error message
     * 
     * Security: Session regeneration untuk mencegah session fixation
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Ambil credentials dari form
        $credentials = $request->only('email', 'password');

        // Attempt login dengan remember me option
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Regenerate session untuk keamanan
            $request->session()->regenerate();
            
            // Redirect berdasarkan role (admin atau user)
            return redirect()->intended($this->redirectPath())
                ->with('success', 'Welcome back!');
        }

        // Jika login gagal, kembalikan error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->except('password'));
    }

    /**
     * METHOD: register()
     * Fungsi: Memproses registrasi user baru
     * 
     * Validasi:
     * - name: wajib, string, max 255 karakter
     * - email: wajib, format email, max 255, harus unik di database
     * - password: wajib, minimal 3 karakter, harus sama dengan konfirmasi
     * 
     * Steps:
     * 1. Validasi input
     * 2. Buat user baru dengan role 'user'
     * 3. Password di-hash menggunakan Hash::make() untuk keamanan
     * 4. Auto login user baru
     * 5. Redirect ke homepage
     */
    public function register(Request $request)
    {
        // Validasi input registrasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:3|confirmed',  // confirmed = harus ada password_confirmation
        ]);

        // Buat user baru di database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),  // Hash password untuk keamanan
            'role' => 'user'  // Default role: user biasa (bukan admin)
        ]);

        // Auto login user yang baru registrasi
        Auth::login($user);

        return redirect()->route('home')
            ->with('success', 'Registration successful! Welcome to Groceria.');
    }

    /**
     * METHOD: logout()
     * Fungsi: Logout user dan hapus semua session
     * 
     * Security Steps:
     * 1. Logout user dengan Auth::logout()
     * 2. Invalidate session (hapus semua data session)
     * 3. Regenerate CSRF token untuk keamanan
     */
    public function logout(Request $request)
    {
        // Logout user
        Auth::logout();
        
        // Hapus semua session data
        $request->session()->invalidate();
        
        // Generate CSRF token baru
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'You have been logged out successfully.');
    }

    /**
     * METHOD: redirectPath()
     * Fungsi: Menentukan path redirect setelah login berdasarkan role
     * 
     * Logic:
     * - Jika user adalah Admin (role = 'admin'): redirect ke admin dashboard
     * - Jika user biasa (role = 'user'): redirect ke homepage
     * 
     * Return: String route name
     */
    protected function redirectPath()
    {
        $user = Auth::user();
        
        // Cek role user
        if ($user && $user->isAdmin()) {
            return route('admin.dashboard');  // Admin -> Dashboard
        }
        return route('home');  // User biasa -> Homepage
    }
}

