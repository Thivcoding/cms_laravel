<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
     //
    public function register(Request $res){
        $input = $res->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'password'=>'required|min:6'
        ]);

        $input['password'] = Hash::make($res->password);

        $register = User::create($input);

        $token = JWTAuth::fromUser($register);

        return response()->json([
            'status'=>"200",
            'message'=>"Register sucessfully",
            'data'=>$register,
            'token'=>$token
        ]);
    }

    public function login(Request $res){
        $input = $res->only('email','password');

        if (!$token = JWTAuth::attempt($input)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Login successful',
            'user' => auth()->user()->role,
            'token' => $token,
        ]);
    }
}
