<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ApiTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request, ApiTokenService $tokens)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'name' => ['sometimes', 'string', 'max:191'],
            'abilities' => ['sometimes', 'array'],
            'abilities.*' => ['string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || $user->status !== 'active' || ! Hash::check($data['password'], (string) $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        $result = $tokens->create(
            $user,
            $data['name'] ?? 'API login',
            $data['abilities'] ?? ['*'],
        );

        return response()->json([
            'token' => $result['token'],
            'abilities' => $result['record']->abilities,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'church_id' => $user->church_id,
                'status' => $user->status,
            ],
        ]);
    }
}
