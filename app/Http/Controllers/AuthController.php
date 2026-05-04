<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm() {
        return view('auth.login');
    }

    public function showUserLoginForm() {
        return view('auth.userLogin');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.products', ['locale' => app()->getLocale()]));
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function userLogin(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('products.index', ['locale' => app()->getLocale()]));
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->forget('url.intended');
        $request->session()->forget('login_web_59ba36addc2b2f9401580f014c7f013d'); // مسح مفتاح الحماية في الجلسة
        return redirect()->route('userLogin', ['locale' => app()->getLocale()]);
    }
}
