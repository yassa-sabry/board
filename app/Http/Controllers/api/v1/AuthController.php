<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Contracts\Providers\Auth as ProvidersAuth;

class AuthController extends Controller
{
    public function Login(LoginRequest $request){
        $data=$request->only('email','password');
        $token=auth('api')->attempt($data);
        if(!$token){
            return response()->json(['massage'=>'fuck you']);
        }
        return response()->json(['access_token'=>$token,'expired'=>auth('api')->factory()->getTTL()*60]);
        
    }
    public function me(){
        return response()->json(auth::user());
    }
    public function logout(){
        auth('api')->logout();
        return response()->json(['massege'=>'logout succ']);
    }
    public function refersh(){
        $token=auth('api')->refersh();
        return response()->json(['access_token'=>$token,'expired'=>auth('api')->factory()->getTTL()*60]);
    }

}
