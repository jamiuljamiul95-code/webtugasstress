<?php
namespace Core;

class ApiRouter
{
    protected $routes = [];

    public function __construct()
    {
        $this->loadApiRoutes();
    }

    public function dispatch($url, $method, Request $request, Response $response)
    {
        // Remove /api prefix
        $path = substr($url, 4);

        // Route matching
        foreach ($this->routes as $route => $config) {
            if ($this->matchRoute($route, $path, $params)) {
                $callback = $config['callback'];
                if (is_array($callback)) {
                    $controller = new $callback[0]();
                    $method = $callback[1];
                    $result = $controller->$method($request, $response, $params);
                    $response->json($result);
                    return;
                }
            }
        }

        $response->json(['success' => false, 'message' => 'API endpoint not found'], 404);
    }

    protected function loadApiRoutes()
    {
        $apiRoutes = dirname(__DIR__) . '/api/routes.php';
        if (file_exists($apiRoutes)) {
            $this->routes = require_once $apiRoutes;
        }
    }

    protected function matchRoute($route, $url, &$params)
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
}