<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class CustomAuthController extends Controller
{
    public function index()
    {
        return view('signin');
    }  
    
    public function customSignin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        if ($this->attemptLogin($request, $credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('contribuyentes');
        }
        return back()->withErrors(['password' => 'Las credenciales no coinciden']);
    }

    protected function attemptLogin(Request $request, array $credentials)
    {
        $usuario = User::where('email', $credentials['email'])->first();
        $usuario = User::where('password', $credentials['password'])->first();
        if ($usuario) {
            Auth::login($usuario);
            return true;
        }
        return false;
    }

    public function registration()
    {
        return view('register');
    }

    public function customRegister(Request $request)
    {  
        $request->validate([
                'name' => 'required|min:5',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:6',
                'confirmpassword' => 'required|min:6',
            ],
            [
                'name.required' => 'Userame is required',
                'email.required' => 'Email is required',
                'password.required' => 'Password is required',
                'confirmpassword.required' => 'Confirm Password is required',
            ]
        );
        $data = $request->all();
        $check = $this->create($data);
        
        return redirect("signin")->withSuccess('You have signed-in');
    }

    public function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'confirmpassword' => Hash::make($data['confirmpassword'])
        ]);
    }
    
    public function signOut() {
        Session::flush();
        Auth::logout();
        return Redirect('signin');
    }
}
