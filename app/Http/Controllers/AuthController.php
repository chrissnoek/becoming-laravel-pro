<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Services\PassportTokenService;

class AuthController extends Controller
{
    public function __construct(
        private readonly PassportTokenService $tokenService,
    ) {}

    public function login(AuthLoginRequest $request): JsonResponse
    {
        $responseBody = $this->tokenService->issueToken($request->validated('email'), $request->validated('password'));

        return response()->json([
            'access_token' => $responseBody['access_token'],
            'token_type' => $responseBody['token_type'],
            'expires_in' => $responseBody['expires_in'],
        ]);
    }

    public function register(AuthRegisterRequest $request): JsonResponse
    {
        $result = DB::transaction(function () use ($request) {
            User::create([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'password' => $request->validated('password'), // password is hashed in the model
            ]);

            $responseBody = $this->tokenService->issueToken($request->validated('email'), $request->validated('password'));

            return [
                'access_token' => $responseBody['access_token'],
                'token_type' => $responseBody['token_type'],
                'expires_in' => $responseBody['expires_in'],
            ];
        });

        return response()->json($result, 201);
    }
}
