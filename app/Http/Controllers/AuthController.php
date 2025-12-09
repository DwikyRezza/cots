<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        // Hardcoded logic as per requirements
        if ($username === 'admin' && $password === 'admin123') {
            session([
                'user' => [
                    'username' => 'admin',
                    'role' => 'admin'
                ],
                'role' => 'admin' // storing role directly for easier access
            ]);
            return redirect()->route('products.index')->with('success', 'Berhasil masuk sebagai Admin');
        }

        if ($username === 'user' && $password === 'user123') {
            session([
                'user' => [
                    'username' => 'user',
                    'role' => 'user'
                ],
                'role' => 'user'
            ]);
            return redirect()->route('products.index')->with('success', 'Berhasil masuk sebagai User');
        }

        return back()->withErrors(['message' => 'Kombinasi username dan password salah']);
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Berhasil keluar');
    }
}
