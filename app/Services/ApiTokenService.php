<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Pengguna;
use App\Models\PersonalAccessToken;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

class ApiTokenService
{
    /**
     * @return array{plainTextToken: string, accessToken: PersonalAccessToken}
     */
    public function issueToken(
        Admin|Pengguna $actor,
        string $name = 'api',
        ?CarbonInterface $expiresAt = null
    ): array {
        $rawSecret = Str::random(48);
        $role = $actor instanceof Admin ? 'admin' : 'user';

        $accessToken = PersonalAccessToken::create([
            'tokenable_type' => $actor::class,
            'tokenable_id' => $actor->getKey(),
            'name' => $name,
            'token' => hash('sha256', $rawSecret),
            'abilities' => [$role],
            'expires_at' => $expiresAt,
        ]);

        return [
            'plainTextToken' => $accessToken->id.'|'.$rawSecret,
            'accessToken' => $accessToken,
        ];
    }

    public function resolveToken(?string $bearerToken): ?PersonalAccessToken
    {
        if (! $bearerToken || ! str_contains($bearerToken, '|')) {
            return null;
        }

        [$id, $rawSecret] = explode('|', $bearerToken, 2);

        if (! ctype_digit($id) || $rawSecret === '') {
            return null;
        }

        $token = PersonalAccessToken::with('tokenable')->find((int) $id);

        if (! $token || ! $token->tokenable) {
            return null;
        }

        if (! hash_equals($token->token, hash('sha256', $rawSecret))) {
            return null;
        }

        if ($token->expires_at && $token->expires_at->isPast()) {
            return null;
        }

        if (! $token->last_used_at || $token->last_used_at->lt(now()->subMinute())) {
            $token->forceFill(['last_used_at' => now()])->save();
        }

        return $token;
    }

    public function revokeAllFor(Admin|Pengguna $actor): int
    {
        return PersonalAccessToken::where('tokenable_type', $actor::class)
            ->where('tokenable_id', $actor->getKey())
            ->delete();
    }
}
