<?php

namespace App\Services;

use App\Interfaces\Services\AuthServiceInterface;
use App\Interfaces\Repositories\UserRepositoryInterface;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService implements AuthServiceInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function register(array $data): array
    {
        $data['password'] = Hash::make($data['password']);
        
        $user = $this->userRepository->create($data);
        
        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'token' => $token,
            'user'  => new UserResource($user),
        ];
    }

    public function login(array $credentials): array
    {
        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        $user = $this->userRepository->findByEmail($credentials['email']);

        // Create token
        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'token' => $token,
            'user'  => new UserResource($user),
        ];
    }

    public function logout($user): array
    {
        $user->currentAccessToken()->delete();

        return ['message' => 'Logged out.'];
    }

    public function me($user): array
    {
        return [
            'user' => new UserResource($user),
        ];
    }
}
