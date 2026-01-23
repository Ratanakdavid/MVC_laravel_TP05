<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $fields = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        if (!Auth::attempt($fields)) {
            return response()->json(['message' => 'Bad credentials'], 401);
        }

        $user = Auth::user();
        // Create token
        $token = $user->createToken('DevToken')->accessToken;

        return response()->json([
            'user' => $user->load('roles'),
            'token' => $token
        ], 200);
    }
}
