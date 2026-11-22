<?php

namespace Services;

use InvalidArgumentException;
use Models\Users;
use PDOException;
use Repositories\UsersRepositoryInterface;

class UsersService implements UsersServiceInterface
{
    public function __construct(private UsersRepositoryInterface $usersRepository) {}
    

    public function register(string $userName, string $password): bool 
    {   $userName = trim($userName);
        if($userName===''){throw new InvalidArgumentException("Username cannot be blank");}
        if(mb_strlen($userName)>20){throw new InvalidArgumentException("Name cannot be more than 20 characters");}
        if(mb_strlen($password)<8){throw new InvalidArgumentException("Password must be more than 8 charcters long");}
        if($this->usersRepository->findByUserName($userName)!==null){throw new InvalidArgumentException("This username is already used");}

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $newUser = new Users(null,$userName,$passwordHash,null);
        try{
            return $this ->usersRepository->insert($newUser);
        }catch(PDOException $e){
            if ($e->getCode() === '23000') throw new InvalidArgumentException("This name is already used");
            throw $e;
        }
    }

    public function login(string $userName, string $password): ?Users
    {
        $user = $this->usersRepository->findByUserName($userName);
        if($user===null){return null;}
       
        if (password_verify($password,$user->getPasswordHash())){
            return $user;
        }else{
            return null;
        }
    }
} 