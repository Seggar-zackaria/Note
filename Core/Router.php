<?php

namespace Core;

use Core\Middleware\Middleware;
use Core\Middleware\Guest;

class Router
{
    protected array $routes = [];

    public function add(string $method, string $uri, string $controller)
    {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller,
            'middleware' => null
        ];

        return $this;
    }


    public function get(string $uri, string $controller)
    {
        return $this->add("GET", $uri, $controller);
    }

    public function post(string $uri, string $controller)
    {
        return $this->add("POST", $uri, $controller);

    }

    public function put(string $uri, string $controller)
    {
        return $this->add('PUT', $uri, $controller);

    }

    public function delete(string $uri, string $controller)
    {
        return $this->add('DELETE', $uri, $controller);

    }

    public function patch(string $uri, string $controller)
    {
        return $this->add('PATCH', $uri, $controller);

    }


    public function abort($status = 404)
    {
        http_response_code($status);
        require base_Path("views/$status.php");
        die();
    }


    public function only($key)
    {

        $this->routes[array_key_last($this->routes)]['middleware'] = $key;
        return $this;
    }

    public function previousUrl()
    {
        return $_SERVER['HTTP_REFERER'];
    }

    public function route($uri, $method)
    {
        $requestMethod = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && strtoupper($route['method']) === $requestMethod) {
              if ($route['middleware']) {
                Middleware::resolve($route['middleware']);
              }

                return require base_Path("Http/controllers/"  . $route['controller']);

            }
        }

        $this->abort();
    }
}


