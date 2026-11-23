<?php

namespace Controllers;

use InvalidArgumentException;
use Services\UsersServiceInterface;
use Services\UsersService;
use Repositories\UsersRepository;


class UsersController extends BaseController
{
    private UsersServiceInterface $usersService;

    public function __construct()
    {
        $repository = new UsersRepository();
        $this->usersService = new UsersService($repository);
    }

    public function createUser(): void
    {
        $this -> renderView('register');
    }

    public function storeUser(): void
    {
        
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confrimPassword = trim($_POST['confirmPassword'] ?? '');
        if($password != $confrimPassword){
            $this -> renderView('register',[
                'errorMessage' => "The passwords do not match",
                'username' => $username]);
                return;
        }
        try{
            $this -> usersService -> register($username,$password);
            header('Location: ' . BASE_URL . 'login'); exit;
        }catch(InvalidArgumentException $e){
            $this -> renderView('register',['errorMessage' => $e->getMessage(),'username'=> $username]);
        }
        
    }
}