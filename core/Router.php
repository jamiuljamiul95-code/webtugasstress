<?php
namespace Core;

class Router
{
    protected $routes = [];
    protected $middlewares = [];

    public function add($method, $route, $callback, $middlewares = [])
    {
        $this->routes[$method][$route] = [
            'callback' => $callback,
            'middlewares' => $middlewares
        ];
        return $this;
    }

    public function get($route, $callback, $middlewares = [])
    {
        return $this->add('GET', $route, $callback, $middlewares);
    }

    public function post($route, $callback, $middlewares = [])
    {
        return $this->add('POST', $route, $callback, $middlewares);
    }

    public function put($route, $callback, $middlewares = [])
    {
        return $this->add('PUT', $route, $callback, $middlewares);
    }

    public function delete($route, $callback, $middlewares = [])
    {
        return $this->add('DELETE', $route, $callback, $middlewares);
    }

    public function dispatch($url, Request $request, Response $response)
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $url = '/' . trim($url, '/');

        // Handle API routes
        if (strpos($url, '/api/') === 0) {
            return $this->handleApi($url, $method, $request, $response);
        }

        // Find matching route
        foreach ($this->routes[$method] ?? [] as $route => $config) {
            if ($this->matchRoute($route, $url, $params)) {
                // Run middlewares
                foreach ($config['middlewares'] as $middleware) {
                    $middlewareObj = new $middleware();
                    $middlewareObj->handle($request, $response);
                }

                // Call controller
                $callback = $config['callback'];
                if (is_array($callback)) {
                    $controller = new $callback[0]();
                    $method = $callback[1];
                    $controller->$method($request, $response, $params);
                } else {
                    call_user_func($callback, $request, $response, $params);
                }
                return;
            }
        }

        throw new \Exception('Route not found', 404);
    }

    private function matchRoute($route, $url, &$params)
    {
        $routePattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_\-]+)', $route);
        $routePattern = '#^' . $routePattern . '$#';

        if (preg_match($routePattern, $url, $matches)) {
            array_shift($matches);
            $params = $matches;
            return true;
        }
        return false;
    }

    private function handleApi($url, $method, Request $request, Response $response)
    {
        // API routing logic
        $api = new \Core\ApiRouter();
        $api->dispatch($url, $method, $request, $response);
    }
}