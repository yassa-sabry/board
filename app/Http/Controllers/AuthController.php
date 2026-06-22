<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\SignUpRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showSignForm(){
        return view('auth.signUp',['title'=>'signingup']);
    }
    

    public function signUp(SignUpRequest $request){
        $user=new User();
        $user->name=$request->input('name');
        $user->password=$request->input('password');
        $user->email=$request->input('email');
        $user->save();
        Auth::login($user);
        return redirect('/');
    }
    
    public function showLoginForm(){
        return view('auth.login',['title'=>'login with your account']);
    }


    public function login(LoginRequest $request){
       // dd($request->all());
        $data=$request->only('password','email');
        if(Auth::attempt($data)){
            $request->session()->regenerate();
            return redirect('/');
        }else{
            return back()->withErrors([
                'email'=>'data arenot matches '
            ])->withInput();

        }
        
    }

    public function  logout(){
        Auth::logout();
         return redirect('/');
    }
}
