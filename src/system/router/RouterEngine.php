<?php

class Router_RouterEngine
{
    private $routes = array();

    public function add($method, $uri, $handler, $middleware)
    {
        $this->routes[] = array(
            'method' => strtoupper($method),
            'uri' => '/' . trim($uri, '/'),
            'handler' => $handler,
            'middleware' => $middleware,
        );
    }

    public function dispatch($method, $uri)
    {
        $method = strtoupper($method);
        $uri = '/' . trim($uri, '/');
        if ($uri === '//') $uri = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || $route['uri'] !== $uri) continue;

            foreach ($route['middleware'] as $mwClass) {
                $mw = new $mwClass();
                $mw->handle();
            }

            $controller = new $route['handler'][0]();
            $action = $route['handler'][1];
            $controller->$action();
            return;
        }

        http_response_code(404);
        Core_View::render('errors.404', array('title' => '404'));
    }
}
