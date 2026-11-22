<?php

namespace Repositories;

use Database\Database;
use Models\Users;
use PDO;

class UsersRepository implements UsersRepositoryInterface
{
    public function insert(Users $user) : bool 
    {
        $query = "INSERT INTO users (user_name, password_hash) VALUES (:userName, :passwordHash)";
        $params = [':userName' => $user->getName(), ':passwordHash' => $user->getPasswordHash()];
        return Database::executeQuery($query,$params)->rowCount()>0;
    }
    
    public function findById(int $id): ?Users
    {
     $query = "SELECT * FROM users Where id = :id";
     $stmt = Database::executeQuery($query,[':id' => $id]);   
     $row = $stmt -> fetch(PDO::FETCH_ASSOC);
     return $row ? Users::fromArray($row) : null;
    }

    
    public function findByUserName(string $userName): ?Users
    {
      $query = "SELECT * FROM users Where user_name = :userName";
      $stmt = Database::executeQuery($query,[':userName' => $userName]);
      $row = $stmt -> fetch(PDO::FETCH_ASSOC);
      return $row ? Users::fromArray($row) : null;    
    }
}