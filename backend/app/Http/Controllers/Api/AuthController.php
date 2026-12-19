<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\DgSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:4'],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        $token = $user->createToken('dg-api')->plainTextToken;

        return response()->json(['user' => DgSerializer::user($user), 'token' => $token], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower(trim($validated['email'])))->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Invalid email or password.'], 401);
        }

        $token = $user->createToken('dg-api')->plainTextToken;

        return response()->json(['user' => DgSerializer::user($user), 'token' => $token]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user('sanctum');

        return response()->json(['user' => $user ? DgSerializer::user($user) : null]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = $request->user();
        $user->update([
            'name' => trim($validated['name']),
            'phone' => $validated['phone'] ?? null,
        ]);

        return response()->json(['user' => DgSerializer::user($user->fresh())]);
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $current = (string) ($request->input('currentPassword') ?? $request->input('current_password', ''));
        $next = (string) ($request->input('newPassword') ?? $request->input('new_password', ''));

        if (! $current || strlen($next) < 6) {
            return response()->json(['message' => 'Current password and new password (min 6 characters) are required.'], 400);
        }

        $user = $request->user();
        if (! Hash::check($current, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect.'], 400);
        }

        $user->update(['password' => $next]);

        return response()->json(['ok' => true, 'message' => 'Password updated successfully.']);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user('sanctum')?->currentAccessToken()?->delete();

        return response()->json(['ok' => true]);
    }
}
