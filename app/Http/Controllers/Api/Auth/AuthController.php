<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Email atau Password Salah'
            ], 401);
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            return response()->json([
                'message' => 'Akun tidak aktif. Hubungi administrator.',
            ], 403);
        }

        $user->tokens()->delete();

        $token = $user->createToken(
            name: 'auth-token',
            abilities: [$user->role->value],
        )->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token'   => $token,
            'user'    => [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'role'     => $user->role->value,
                'division' => $user->division?->name,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout Berhasil']);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('division');

        return response()->json([
            'id'          => $user->id,
            'name'        => $user->name,
            'email'       => $user->email,
            'employee_id' => $user->employee_id,
            'role'        => $user->role->value,
            'role_label'  => $user->role->label(),
            'division'    => $user->division?->name,
            'is_active'   => $user->is_active,
        ]);
    }
}
