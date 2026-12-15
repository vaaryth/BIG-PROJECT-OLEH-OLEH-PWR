<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(Request $request): View
    {
        $role = $request->query('role');

        if (! in_array($role, ['admin', 'customer'], true)) {
            return view('auth.portal');
        }

        return view('auth.login', ['role' => $role]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:admin,customer'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email, password, atau jenis akun yang dipilih tidak sesuai.'])
                ->onlyInput('email', 'role');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.products.index');
        }

        $intendedPath = parse_url((string) $request->session()->get('url.intended'), PHP_URL_PATH);
        if (in_array($intendedPath, ['/keranjang', '/checkout', '/pesanan-saya'], true)) {
            return redirect()->intended(route('storefront'));
        }

        return redirect()->route('storefront');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('storefront')->with('success', 'Kamu berhasil keluar dari akun.');
    }
}
