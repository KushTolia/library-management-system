<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Handle a user's login request and issue an API token.
     */
    public function login(Request $request)
    {
        // 1. Validate the incoming request (device_name is no longer required)
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Find the user by their email
        $user = User::where('email', $request->email)->first();

        // 3. Check if the user exists and the password is correct
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }
        
        // 4. Create a new Sanctum token with a generic name
        $token = $user->createToken('api-token')->plainTextToken;

        // 5. Return the token in the response
        return response()->json([
            'token' => $token,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
            ]
        ]);
    }

    /**
     * Handle a user's logout request by revoking their current token.
     */
    public function logout(Request $request)
    {
        // This method is unchanged and still correct
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Successfully logged out.']);
    }
}