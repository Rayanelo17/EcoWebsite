<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\validator;
use App\Models\User;
use Laravel\Sanctum;

class AuthenticationController extends Controller
{
    //
    public function signUp(Request $request){
            $formFileds = $request->validate([
                'name' => 'required',
                'email' => 'required|min:6|max:100',
                'password' => 'required|min:3|max:12'
            ]);
            $formFileds['password'] = bcrypt($formFileds['password']);
            $user = User::create($formFileds);
            $token = $user->createToken('secret_token')->plainTextToken;
            return response()->json([
                'error' => FALSE,
                'token' => $token,
                'message' => 'le utilisateur est ajouter avec success'
            ], 200);
    }
    public function logIn(Request $request){
            $formFileds = $request->validate([
                'email' => 'required|min:6|max:100',
                'password' => 'required|min:3|max:12'
            ]);
            if(Auth::attempt(['email' => $formFileds['email'], 'password' => $formFileds['password']])){ 
                    $user = Auth::user();
                    $token = $user->createToken('secret_token')->plainTextToken;
                    return response()->json(['success' => $token],200); 
                }
                return response()->json([
                    'message' => 'your credintiales are incorrect'
                ], 401);
            }
}