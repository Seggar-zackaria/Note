<?php

use Core\Response;

function dd($value)
{
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die();
}

function urlis($value): bool
{
    return $_SERVER['REQUEST_URI'] === "$value";
}

function authorise($condition)
{
    if ($condition) {
        abort(Response::FORBIDDEN);
    }
}

function abort($status = 404)
{
    http_response_code($status);
    require base_Path("views/$status.php");
    die();
}

/**
 * @param $path
 * @return string
 */
function base_Path($path): string
{
    return BASE_PATH . $path;
}

/**
 * @param $path
 * @param array $attributes
 * @return string
 */
function view($path, array $attributes = []): string
{
    extract($attributes);

    return require base_Path("views/" . $path);
}


function redirect($location)
{
    header('Location: ' . $location);
    exit();
}


function old($key, $default = '') {
        return Core\Session::get('old')[$key] ?? $default;
}