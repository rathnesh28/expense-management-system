<?php

class Core_Application
{
    private $config = array();

    public function __construct()
    {
        $this->config = require ROOT_PATH . '/app/settings/app.php';
        Core_Config::setItems($this->config);
        date_default_timezone_set(Core_Config::get('app.timezone', 'UTC'));
        Core_Session::start();
        Database_Connection::init($this->config['database']);
    }

    public function run()
    {
        $router = new Router_RouterEngine();
        $routes = require ROOT_PATH . '/app/routes/web.php';

        foreach ($routes as $route) {
            $router->add($route[0], $route[1], $route[2], isset($route[3]) ? $route[3] : array());
        }

        $router->dispatch(Core_Request::method(), Core_Request::uri());
    }
}
