<?php

class Core_Controller
{
    protected function view($view, $data = array(), $layout = 'main')
    {
        Core_View::render($view, $data, $layout);
    }

    protected function redirect($path)
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function validate($data, $rules)
    {
        return new Validations_Validator($data, $rules);
    }
    protected function verifyCsrf()
{
    if (!Core_Session::verifyCsrf(Core_Request::input('_token'))) {
        http_response_code(403);
        Core_Session::flash('message', 'Invalid request. Please try again.');
        $back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : url('login');
        header('Location: ' . $back);
        exit;
    }
}
}
