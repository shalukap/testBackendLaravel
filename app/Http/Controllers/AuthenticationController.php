<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class AuthenticationController extends Controller
{
    public function login(Request $request)
    {
       try {
          $credentials = $request->validate([
              'email' => 'required|email',
              'password' => 'required|string|min:6',
          ]);
          if (!Auth::attempt($credentials)) {
              return response()->json(['error' => 'Invalid credentials'], 401);
          }
           $user = Auth::user();
           $user->tokens()->delete(); // Invalidate previous tokens
           $token = $user->createToken('auth_token')->plainTextToken;
           return response()->json([
               'access_token' => $token,
               'token_type' => 'Bearer',
           ]);
       } catch (\Exception $e) {
           return response()->json(['error' => 'Login failed'], 500);
       }
    }
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'message' => 'User registered successfully',
        ], 201);
    }
    public function logout(Request $request)
    {        
        $user = Auth::user();
        $user->tokens()->delete(); // Invalidate all tokens
        return response()->json(['message' => 'Logged out successfully'], 200);
    }   
}
