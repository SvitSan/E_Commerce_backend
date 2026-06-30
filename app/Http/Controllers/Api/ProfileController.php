<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // GET /api/profile
    public function show(Request $request)
    {
        // $request->user() = the logged in user (from token)
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'Profile fetched',
            'data'    => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'created_at' => $user->created_at->format('d M Y'),
            ],
        ]);
    }

    // PUT /api/profile
    public function update(Request $request)
    {
        $user = $request->user();

        // Validate profile update
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        // Update user profile
        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data'    => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'created_at' => $user->created_at->format('d M Y'),
            ],
        ]);
    }

    // PUT /api/profile/password
    public function changePassword(Request $request)
    {
        $user = $request->user();

        // Validate password change request
        $validated = $request->validate([
            'current_password' => 'required|string|min:8',
            'new_password'     => 'required|string|min:8|confirmed|max:255',
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
                'data'    => null,
            ], 422);
        }

        // Check if new password is different from current
        if (Hash::check($validated['new_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'New password must be different from current password',
                'data'    => null,
            ], 422);
        }

        // Update password
        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        // Revoke all existing tokens (force re-login on all devices)
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully. Please login again.',
            'data'    => null,
        ]);
    }
}
