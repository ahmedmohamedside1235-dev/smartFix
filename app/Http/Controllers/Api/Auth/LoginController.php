<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Fixer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
                'regex:/^[a-zA-Z]+[0-9A-Za-z._-]*@(gmail\.com|yahoo\.org)$/',
            ],
            'password' => 'required|min:8',
        ]);

        $user = Fixer::where('email', $request->email)->first();

        if (!$user) $user = Client::where('email', $request->email)->first();


        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email or Password is incorrect.'
            ], 401);
        }

        $user->tokens()->delete();

        if ($user->is_banned) {
            return response()->json([
                'message' => 'Your Account is banned from the admin.'
            ], 403);
        }


        if ($user instanceof Fixer && !$user->approved) {
            return response()->json([
                'message' => 'Your Account is not approved yet.'
            ], 403);
        }

        if ($user instanceof Client) {
            $user->append('age');
        }

        $token = $user->createToken('auth_user', ["*"], now()->addDays(7))->plainTextToken;

        return response()->json([
            'message' => 'Login successfully.',
            'token' => $token,
            "user" => $user
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'logout successfully'
        ]);
    }
}
