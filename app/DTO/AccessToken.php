<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class AccessToken
{
    public function __construct(
        public string $accessToken,
        public string $tokenType,
        public int $expiresIn,
    ) {}

    public static function fromPassportResponse(array $responseBody): self
    {
        return new self(
            $responseBody['access_token'],
            $responseBody['token_type'],
            $responseBody['expires_in'],
        );
    }
}
