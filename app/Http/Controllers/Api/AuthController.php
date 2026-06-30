<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // POST /api/register
    public function register(Request $request)
    {
        // Validate input from Vue with detailed rules
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email|max:255',
            'password'              => 'required|string|min:8|confirmed|max:255',
            'password_confirmation' => 'required|string',
        ]);

        // Create new user in database
        // Hash::make() encrypts the password - NEVER store plain password!
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Create token for this user so they can login immediately after register
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'data'    => [
                'user'  => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ],
                'token' => $token,
            ],
        ], 201); // 201 = Created
    }

    // POST /api/login
    public function login(Request $request)
    {
        // Validate login credentials
        $validated = $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        // Auth::attempt() checks email and password
        // Returns true if correct, false if wrong
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password',
                'data'    => null,
            ], 401); // 401 = Unauthorized
        }

        // Get the logged in user
        $user = Auth::user();

        // Delete old tokens (prevents multiple sessions)
        $user->tokens()->delete();

        // Create fresh token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data'    => [
                'user'  => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ],
                'token' => $token,
            ],
        ]);
    }

    // POST /api/logout
    // Protected - needs token
    public function logout(Request $request)
    {
        // Delete only current token
        // This is like destroying the hotel key card
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
            'data'    => null,
        ]);
    }
}
