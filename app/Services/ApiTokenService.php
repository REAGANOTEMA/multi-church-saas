<?php

namespace App\Services;

use App\Models\ApiToken;
use App\Models\User;

class ApiTokenService
{
    public function create(User $user, string $name, array $abilities = ['*'], ?\DateTimeInterface $expiresAt = null): array
    {
        $token = bin2hex(random_bytes(32));

        $record = ApiToken::create([
            'user_id' => $user->id,
            'name' => $name,
            'token_hash' => hash('sha256', $token),
            'abilities' => $abilities,
            'expires_at' => $expiresAt,
        ]);

        return ['token' => $token, 'record' => $record];
    }

    public function revoke(ApiToken $token): void
    {
        $token->update(['revoked_at' => now()]);
    }
}
