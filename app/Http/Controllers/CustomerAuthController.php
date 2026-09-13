<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CustomerAuthController extends Controller
{
    /**
     * Show the customer registration form.
     */
    public function showRegister()
    {
        return view('customer.register');
    }

    /**
     * Handle customer registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:customers,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'phone'    => 'nullable|string|max:20',
        ]);

        $customer = Customer::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
            'phone'    => $request->phone,
        ]);

        Auth::guard('customer')->login($customer);

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $customer->name);
    }

    /**
     * Show the customer login form.
     */
    public function showLogin()
    {
        if (Auth::guard('web')->check() && Auth::guard('web')->user()->isAdmin()) {
            return redirect()->to('/admin');
        }

        return view('customer.login');
    }

    /**
     * Handle unified auto-detect login (admin or customer).
     *
     * Tries admin guard first, then customer guard — no role selection needed.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        // 1️⃣  Try admin (web guard) first
        if (Auth::guard('web')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            session()->forget('url.intended');
            return redirect()->to('/admin')
                ->with('success', 'Selamat datang, Admin!');
        }

        // 2️⃣  Try customer guard
        if (Auth::guard('customer')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'))
                ->with('success', 'Selamat datang kembali, ' . Auth::guard('customer')->user()->name . '!');
        }

        // ❌  Both failed
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Handle customer logout.
     */
    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar.');
    }
}
