<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Minimal password-gate login for the admin dashboard.
 * The password lives in config/portfolio.php (ADMIN_PASSWORD env).
 */
class AuthController extends Controller
{
    public function show()
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string']]);

        $hash  = config('portfolio.admin_password_hash');
        $plain = config('portfolio.admin_password');

        $ok = $hash
            ? Hash::check($request->input('password'), $hash)
            : hash_equals((string) $plain, (string) $request->input('password'));

        if (! $ok) {
            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        $request->session()->regenerate();
        $request->session()->put('is_admin', true);

        return redirect()->route('admin.messages');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('is_admin');
        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
