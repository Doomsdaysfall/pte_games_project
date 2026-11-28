<?php
session_start();
require_once 'autoloader.php';
require_once 'config/config.php';

use Controllers\GamesController;
use Controllers\UsersController;
use Controllers\HomeController;

$requestUrl = $_GET['url'] ?? '';
$urlParts = explode('/', trim($requestUrl, '/')); // Split the URL into parts


$routes = [
    '' => ['controller' => HomeController::class, 'action' => 'index'],
    'register-create' => ['controller' => UsersController::class, 'action' => 'createUser'],
    'register-store' => ['controller' => UsersController::class, 'action' => 'storeUser'],
    'login' => ['controller' => UsersController::class, 'action' => 'login'],
    'login-store' => ['controller' => UsersController::class,'action' => 'loginStore'],
    'logout' => ['controller' => UsersController::class,'action' => 'logout'], 
    'rps' => ['controller' => GamesController::class,'action' => 'rPSShow'],
    'rps-play' => ['controller' => GamesController::class, 'action' => 'rPSPlay'],
    'gtn' => ['controller' => GamesController::class, 'action' => 'gTNShow'],
    'gtn-play' => ['controller'=>GamesController::class, 'action' => 'gTNPlay'],
    'leaderboard' => ['controller'=>GamesController::class, 'action' => 'leaderboard'],
];

$route = $urlParts[0] ?? '';


if (array_key_exists($route, $routes)) {
    $controller = $routes[$route]['controller'];
    $action = $routes[$route]['action'];
   
    $id = $urlParts[1] ?? null;
  
    $controller = new $controller();
   
    $controller->$action(...(isset($urlParts[1]) ? [(int)$urlParts[1]] : [])); 
} else {
   
    http_response_code(404);
    echo '404 Page Not Found';
}
