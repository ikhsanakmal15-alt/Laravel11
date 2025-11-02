<?php
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {

    public function showLogin(){ 
        return view('auth.login'); 
    }

    public function showRegister(){ 
        return view('auth.register'); 
    }

    public function register(Request $r){
        $r->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        $u = User::create([
            'name' => $r->name,
            'email' => $r->email,
            'password' => Hash::make($r->password),
            'role' => 'user' // default role user
        ]);

        Auth::login($u);

        return redirect()->route('landing'); // user baru diarahkan ke landing page
    }

    public function login(Request $r){
        $creds = $r->only('email','password');

        if(Auth::attempt($creds)){
            $r->session()->regenerate();

            // redirect sesuai role
            if(Auth::user()->role === 'admin'){
                return redirect()->route('admin.dashboard'); // admin
            } else {
                return redirect()->route('landing'); // user biasa
            }
        }

        return back()->withErrors(['email'=>'Credentials invalid']);
    }

    public function logout(Request $r){
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }
}

