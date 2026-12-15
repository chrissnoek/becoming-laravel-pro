<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Http\Resources\AccessTokenResource;
use App\Models\User;
use App\Services\PassportTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function __construct(
        private readonly PassportTokenService $tokenService,
    ) {}

    public function login(AuthLoginRequest $request): AccessTokenResource
    {
        $accessToken = $this->tokenService->issueToken($request->validated('email'), $request->validated('password'));

        return new AccessTokenResource($accessToken);
    }

    public function register(AuthRegisterRequest $request): JsonResponse
    {
        $result = DB::transaction(function () use ($request) {
            User::create([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'password' => $request->validated('password'), // password is hashed in the model
            ]);

            $accessToken = $this->tokenService->issueToken($request->validated('email'), $request->validated('password'));

            return $accessToken;
        });

        return new AccessTokenResource($result)->response()->setStatusCode(201);
    }
}
