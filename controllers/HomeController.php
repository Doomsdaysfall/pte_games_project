<?php

namespace Controllers;

use Controllers\BaseController;

class HomeController extends BaseController
{
    public function index(): void
    {
        $this->renderView('home');
    }
}