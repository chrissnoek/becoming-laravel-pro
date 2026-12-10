<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class TokenRequestFailedException extends Exception
{
    public function __construct(
        private readonly int $status,
        private readonly ?string $error,
        private readonly ?string $errorDescription,
    ) {
        parent::__construct("Passport token request failed with status {$status}");
    }

    public function context(): array
    {
        return [
            'status' => $this->status,
            'error' => $this->error,
            'error_description' => $this->errorDescription,
        ];
    }

    public function render(): JsonResponse
    {
        if ($this->isInvalidCredentials()) {
            return response()->json([
                'message' => 'These credentials do not match our records.',
            ], 401);
        }

        return response()->json([
            'message' => 'Something went wrong.',
        ], 500);
    }

    public function isInvalidCredentials(): bool
    {
        return $this->error === 'invalid_grant';
    }

    public function report(): bool
    {
        return $this->isInvalidCredentials();
    }
}
