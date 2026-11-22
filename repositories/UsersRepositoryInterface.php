<?php

namespace Repositories;

use Models\Users;

interface UsersRepositoryInterface
{
    public function insert(Users $user): bool;
    public function findById(int $id): ?Users;
    public function findByUserName(string $userName): ?Users; 
}
