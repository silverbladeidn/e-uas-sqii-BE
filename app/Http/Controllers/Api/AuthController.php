<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Models\User;
use App\Models\Subjects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            Log::warning('Login gagal untuk email: ' . $validated['email']);
            return ApiResponse::error('Username atau password salah', 401);
        }

        // Token pakai Sanctum (aman)
        $token = $user->createToken('auth_token')->plainTextToken;

        // 🔍 DEBUG: Log info user yang login
        // 🔍 DEBUG: Log info user yang login
        Log::info('=== USER LOGIN SUCCESS ===', [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'token_preview' => substr($token, 0, 20) . '...'
        ]);

        // 🔍 DEBUG: Tambahkan log untuk subject yang diampu
        if ($user->role === 'teacher') {
            $subjects = Subjects::where('teacher_id', $user->id)->get();
            Log::info('=== TEACHER SUBJECTS ===', [
                'teacher_id' => $user->id,
                'subjects_count' => $subjects->count(),
                'subjects' => $subjects->pluck('name')->toArray()
            ]);
        }

        return ApiResponse::success([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                // Tambahkan subjects jika user adalah teacher
                'subjects' => $user->role === 'teacher' ?
                    Subjects::where('teacher_id', $user->id)
                    ->select('id', 'name', 'description')
                    ->get()->toArray() : []
            ],
            'token' => $token
        ], 'Login berhasil');
    }

    // Method untuk cek user yang sedang login
    public function me(Request $request)
    {
        $user = $request->user();

        Log::info('=== CHECK CURRENT USER ===', [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return ApiResponse::success([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        Log::info('=== USER LOGOUT ===', [
            'user_id' => $user->id,
            'name' => $user->name,
        ]);

        $request->user()->currentAccessToken()->delete();

        return ApiResponse::success(null, 'Logout berhasil');
    }
}
