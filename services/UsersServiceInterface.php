<?php

namespace Services;

use Models\Users;

interface UsersServiceInterface
{
    public function register(string $userName, string $password): bool;
    public function login(string $userName, string $password): ?Users;
}