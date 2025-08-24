<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\LoginNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // public function login(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'email' => 'required|email',
    //         'password' => 'required|string|min:8',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['error' => $validator->messages()], 422);
    //     }

    //     $credentials = $request->only(['email', 'password']);

    //     if (Auth::attempt($credentials)) {
    //         $user = Auth::user();
    //         $expiresAt = now()->addSeconds(3600);
    //         $token = request()->user()->createToken('auth_token', ['read:driver', 'read:invoice'], $expiresAt)->plainTextToken;
    //         return response()->json([
    //             'access_token' => $token,
    //             'token_type' => 'Bearer',
    //             'expires_in' => $expiresAt->timestamp - now()->timestamp,
    //             'user' => $user,
    //         ]);
    //     } else {
    //         return response()->json(['error' => 'Invalid email or password'], 401);
    //     }
    // }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|numeric|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->messages()], 422);
        }

        $user = User::firstOrCreate(['phone_number' => $request->phone_number]);

        if (! $user) {
            return response()->json(['error' => 'Invalid phone number'], 401);
        }

        $user->notify(new LoginNotification);

        return response()->json(['message' => 'Text message notification sent.']);
    }

    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|numeric|min:10',
            'login_code' => 'required|numeric|between:111111,999999',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->messages()], 422);
        }

        $user = User::where('phone_number', $request->phone_number)
            ->where('login_code', $request->login_code)
            ->first();

        if ($user) {
            $user->update(['login_code' => null]);

            return $user->createToken($request->login_code)->plainTextToken;
        } else {
            return response()->json(['error' => 'Invalid login code!'], 401);
        }
    }
}
