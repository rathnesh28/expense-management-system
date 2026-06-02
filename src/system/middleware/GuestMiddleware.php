<?php

class Middleware_GuestMiddleware implements Middleware_MiddlewareContract
{
    public function handle()
    {
        if (Core_Session::check()) {
            header('Location: ' . url('dashboard'));
            exit;
        }
    }
}
