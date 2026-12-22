<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $portal = Auth::user()->role === 'admin' ? 'admin' : 'teknisi';

            if ($portal === staff_portal()) {
                return redirect(portal_route($portal.'.dashboard'));
            }
        }

        return view('auth.login-teknisi');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'tech_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $credentials['tech_id'];
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'tech_code';
        $portal = staff_portal();

        if (! Auth::attempt([
            $field => $login,
            'password' => $credentials['password'],
            'is_active' => true,
            'role' => $portal === 'admin' ? 'admin' : 'technician',
        ])) {
            return redirect(portal_route($portal.'.login'))
                ->withErrors(['tech_id' => 'Periksa ID, kata sandi, dan pilihan portal Anda.'])
                ->onlyInput('tech_id');
        }

        $request->session()->regenerate();

        return redirect()->intended(portal_route($portal.'.dashboard'))
            ->with('success', 'Selamat datang, '.Auth::user()->name.'!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(portal_route(staff_portal().'.login'))
            ->with('info', 'Anda telah keluar dari sistem workshop.');
    }
}
