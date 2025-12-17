<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index(){
        return view('auth.login');
    }
    public function login(Request $request){
        $validData = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);
        $email = $validData['email'];
        $password = $validData['password'];
        if(Auth::attempt(['email' => $email, 'password' => $password])){
            $user = Auth::user();
            if($user->role == 'Patient'){
                return redirect()->route('patient.index');
            }
            return redirect()->route('doctor.index');
        }
        return back()->with('alert', 'Invalid credentials');
    }
    public function logout(){
        $user = Auth::user();
        $user->logout;
        return redirect('/');
    }
}
