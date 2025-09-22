<?php

namespace Core\Middleware;

use Core\Middleware\Guest;
use Core\Middleware\Auth;
use Exception;

class Middleware
{
    public const MAP = [
        'guest' => Guest::class,
        'auth' => Auth::class,
    ];


    public static function resolve($key)
    {
        if (!$key) {
            return null;
        }

        $middleware = static::MAP[$key] ?? false;

        if (!$middleware) throw new Exception("No matching middleware found for key '{$key}'.");


        return (new $middleware())->handle();
    }
}