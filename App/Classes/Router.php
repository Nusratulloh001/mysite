<?php


namespace App\Classes;
class Router {
    protected array $routes = [];

    private function addRoute ($method, $path, $handler)
    {
        $this -> routes[$method][$path] = $handler;
    }

    public function getRoutes()
    {
        return $this -> routes;
    }

    public function get ($url, array | callable | string $handler)
    {
        $this -> addRoute('GET', $url, $handler);
    }

    public function post ($url, array | callable | string $handler)
    {
        $this -> addRoute('POST', $url, $handler);
    }

    public function put ($url, array | callable | string $handler)
    {
        $this -> addRoute('PUT', $url, $handler);
    }

    public function patch ($url, array | callable | string $handler)
    {
        $this -> addRoute('PATCH', $url, $handler);
    }

    public function delete ($url, array | callable | string $handler)
    {
        $this -> addRoute('DELETE', $url, $handler);
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];         // 'GET', 'POST' ...
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // '/login', '/' ...


        if (array_key_exists($path, $this -> routes[$method])) {
            $handler = $this -> routes[$method][$path];

            if (is_callable($handler)) {
                call_user_func($handler);
            }
            if (is_string($handler)) {
                $controller = new ("App\\Controllers\\{$handler}")();
                $controller -> index();
            }
            if (is_array($handler)) {
                [$class, $method] = $handler;
                $controller = new ("App\\Controllers\\{$class}")();
                $controller -> $method();
            }
        }
        else {
            http_response_code(404);
            require "/error.php";
        }
        // дальше сам — найди $path в $this->routes[$method]
        // если нашёл — подключи контроллер
        // если не нашёл — 404
    }


}