<?php

namespace App\Models\Concerns;

use App\Models\PersonalAccessToken;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

trait HasApiTokens
{
    public function tokens(): MorphMany
    {
        return $this->morphMany(PersonalAccessToken::class, 'tokenable');
    }

    public function createToken(string $name = 'mobile', ?\DateTimeInterface $expiresAt = null): array
    {
        $plain = Str::random(60);

        $token = $this->tokens()->create([
            'name'       => $name,
            'token'      => hash('sha256', $plain),
            'abilities'  => ['*'],
            'expires_at' => $expiresAt,
        ]);

        return [
            'token'        => $token,
            'plain_text'   => $token->id . '|' . $plain,
        ];
    }

    public function currentAccessToken(): ?PersonalAccessToken
    {
        return $this->accessToken ?? null;
    }

    public function withAccessToken(PersonalAccessToken $token): self
    {
        $this->accessToken = $token;
        return $this;
    }
}
