<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;

use App\Models\User;

class AuthController extends Controller
{

    /**
     * =========================================
     * HALAMAN LOGIN
     * =========================================
     */
    public function showLogin()
    {

        return view('auth.login');
    }



    /**
     * =========================================
     * PROSES LOGIN
     * =========================================
     */
    public function login(Request $request)
    {

        // =========================================
        // VALIDASI
        // =========================================
        $credentials = $request->validate([

            'email' => 'required|email',

            'password' => 'required'

        ]);


        // =========================================
        // LOGIN
        // =========================================
        if (Auth::attempt($credentials, $request->remember)) {

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }


        // =========================================
        // GAGAL LOGIN
        // =========================================
        return back()->with(

            'error',

            'Email atau password salah'

        );
    }



    /**
     * =========================================
     * HALAMAN REGISTER
     * =========================================
     */
    public function showRegister()
    {

        return view('auth.register');
    }



    /**
     * =========================================
     * PROSES REGISTER
     * =========================================
     */
    public function register(Request $request)
    {

        // =========================================
        // VALIDASI
        // =========================================
        $request->validate([

            'name' => 'required|max:255',

            'email' => 'required|email|unique:users,email',

            'password' => 'required|min:6|confirmed'

        ]);


        // =========================================
        // SIMPAN USER
        // =========================================
        User::create([

            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make($request->password)

        ]);


        // =========================================
        // REDIRECT LOGIN
        // =========================================
        return redirect()

            ->route('login')

            ->with(

                'success',

                'Registrasi berhasil'

            );
    }



    /**
     * =========================================
     * LOGOUT
     * =========================================
     */
    public function logout(Request $request)
    {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
