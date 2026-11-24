<?php

namespace Controllers;

use InvalidArgumentException;
use Models\Users;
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

    public function login(): void
    {
        $this -> renderView('login');
    }

    public function loginStore(): void
    {
        $username = trim($_POST['username']?? '');
        $password = trim($_POST['password']?? '');
        $user = $this->usersService->login($username,$password);
        if($user === null){
            $this->renderView('login',['errorMessage'=>"The username or password is invalid!",'username'=>$username]);exit;
        }
        session_regenerate_id(true);
        $_SESSION['userId'] = $user->getId();
        $_SESSION['userName'] = $user->getName();
        header('Location:'.BASE_URL.'');exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location:' . BASE_URL.'login');exit;
    }
}