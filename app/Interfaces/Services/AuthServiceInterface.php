<?php

namespace App\Interfaces\Services;

interface AuthServiceInterface
{
    public function register(array $data): array;
    public function login(array $credentials): array;
    public function logout($user): array;
    public function me($user): array;
}
