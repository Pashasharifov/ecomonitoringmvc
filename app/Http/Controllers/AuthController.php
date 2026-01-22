<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'fin' => ['required', 'string'],
            'password' => ['required'],
        ]);
        $loginData = [
            'fin_code' => $credentials['fin'],
            'password' => $credentials['password'],
        ];
        if (Auth::attempt($loginData)) {
            $request->session()->regenerate();

            return redirect()->intended('/users');
        }

        return back()->withErrors([
            'fin' => 'FIN və ya şifrə yanlışdır.',
        ])->onlyInput('fin');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
