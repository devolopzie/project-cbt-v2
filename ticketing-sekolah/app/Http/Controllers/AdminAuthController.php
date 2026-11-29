<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('dashboard');
        }

        $demoAccounts = User::with('department')
            ->whereIn('role', ['super_admin', 'admin_divisi'])
            ->orderByRaw("CASE WHEN role = 'super_admin' THEN 0 ELSE 1 END")
            ->orderBy('department_id')
            ->get();

        return view('auth.login', compact('demoAccounts'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended('/dashboard');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun Anda tidak memiliki hak akses panel admin.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    /**
     * Quick Demo Switcher untuk memudahkan demo 4 role (Super Admin + 3 Admin Divisi).
     */
    public function demoLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $allowedDemoEmails = [
            'superadmin@wikrama.sch.id',
            'sarpras@wikrama.sch.id',
            'keamanan@wikrama.sch.id',
            'kesiswaan@wikrama.sch.id',
        ];

        if (!in_array($request->email, $allowedDemoEmails, true)) {
            return back()->withErrors(['email' => 'Akun demo tidak valid.']);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user || !$user->isAdmin()) {
            return back()->withErrors(['email' => 'Akun demo belum tersedia. Jalankan php artisan db:seed terlebih dahulu.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Berhasil masuk sebagai ' . $user->name . '.');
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
        return view('auth.register');
    }

    /**
     * Registrasi publik hanya membuat akun warga (role = siswa), BUKAN admin.
     */
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => 'siswa',
        ]);

        return redirect()->route('home')->with('success', 'Pendaftaran akun warga berhasil! Anda dapat memantau tiket melalui portal publik.');
    }
}
