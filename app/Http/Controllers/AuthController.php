<?php

namespace App\Http\Controllers;

use App\Models\Customer;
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
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.products.index'))
                ->with('success', 'Selamat datang, ' . Auth::user()->name);
        }

        return back()->withErrors([
            'email' => 'Email atau password admin tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }public function showChoice()
{
    return view('auth.choose-role');
}

public function showCustomerLogin()
{
    return view('auth.customer-login');
}

public function customerLogin(Request $request)
{
    $validated = $request->validate([
        'email' => ['required', 'email'],
        'phone' => ['required', 'string', 'max:30'],
    ]);

    $customer = Customer::where('email', $validated['email'])
        ->where('phone', $validated['phone'])
        ->first();

    if (! $customer) {
        return back()->withErrors([
            'email' => 'Data pelanggan dengan email dan no. HP tersebut tidak ditemukan di database.',
        ])->onlyInput('email', 'phone');
    }

    session([
        'customer_id' => $customer->id,
        'customer_name' => $customer->name,
    ]);

    return redirect()->route('shop.index')
        ->with('success', 'Selamat datang, ' . $customer->name . '! Anda masuk sebagai pelanggan.');

}
public function showCustomerRegister()
{
    return view('auth.customer-register');
}

public function customerRegister(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:customers,email'],
        'phone' => ['required', 'string', 'max:30'],
        'city' => ['required', 'string', 'max:100'],
        'address' => ['required', 'string'],
    ]);

    $customer = Customer::create($validated);

    session([
        'customer_id' => $customer->id,
        'customer_name' => $customer->name,
    ]);

    return redirect()->route('shop.index')
        ->with('success', 'Registrasi berhasil! Selamat datang, ' . $customer->name . '.');
}
}