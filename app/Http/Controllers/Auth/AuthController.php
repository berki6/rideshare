<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->messages()], 422);
        }

        $credentials = $request->only(['email', 'password']);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $expiresAt = now()->addSeconds(3600);
            $token = request()->user()->createToken('auth_token', ['read:driver', 'read:invoice'], $expiresAt)->plainTextToken;
            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => $expiresAt->timestamp - now()->timestamp,
                'user' => $user,
            ]);
        } else {
            return response()->json(['error' => 'Invalid email or password'], 401);
        }
    }
}
