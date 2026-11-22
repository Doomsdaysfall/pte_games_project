<?php

namespace Controllers;

use Services\UsersServiceInterface;
use Services\UsersService;
use Repositories\UsersRepository;
use Models\Users;

class UsersController extends BaseController
{
    private UsersServiceInterface $usersService;

    public function __construct()
    {
        $repository = new UsersRepository();
        $this->usersService = new UsersService($repository);
    }

    
}