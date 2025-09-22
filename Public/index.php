<?php

use Core\Session;
use Core\ValidationException;

const BASE_PATH = __DIR__ . "/../";

session_start();

require BASE_PATH . 'vendor/autoload.php';
require BASE_PATH . 'Core/functions.php';
require base_Path('Bootstrap.php');

$router = new \Core\Router();
require base_Path('routes.php');


$uri = parse_url($_SERVER['REQUEST_URI'])["path"];
$method = $_POST['_methode'] ?? $_SERVER['REQUEST_METHOD'];


try {
    $router->route($uri, $method);
} catch (ValidationException $e) {
    Session::flash('errors', $e->errors);
    Session::flash('old', $e->old);

    return redirect($router->previousUrl());

}

Session::unflash();