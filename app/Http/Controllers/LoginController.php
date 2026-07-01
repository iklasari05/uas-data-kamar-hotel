<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        return view('auth.login');
    }

    // Proses login
    public function proses(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'login' => true,
                'username' => $user->username
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    // Logout
    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}