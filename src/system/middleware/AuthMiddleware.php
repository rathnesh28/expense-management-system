<?php

class Middleware_AuthMiddleware implements Middleware_MiddlewareContract
{
    public function handle()
    {
        if (!Core_Session::check()) {
            header('Location: ' . url('login'));
            exit;
        }
    }
}
