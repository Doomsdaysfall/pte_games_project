<?php

namespace Controllers;

class BaseController
{
    public function renderView(string $file, array $param = []): void
    {
        foreach ($param as $key => $value) {
            $$key = $value;
        }
        $content = 'views/' . $file . '.php';
        require_once 'views/layout/layout.php';
    }
}