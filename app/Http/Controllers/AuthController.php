<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Resources\UserResource;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);
        $token = JWTAuth::fromUser($user);
        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }
    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);
        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return response()->json([
            'token' => $token,
            'user' => new UserResource(auth()->user()),
        ]);
    }
    public function user()
    {
        
        return new UserResource(auth()->user()->load('posts'));
    }

    // Logout user
    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Logged out']);
    }
}
