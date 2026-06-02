<?php

class Controller_AuthController extends Core_Controller
{
    public function showLogin()
    {
        $this->view('auth/login', array(
            'title' => 'Login',
            'errors' => array(),
            'flash' => Core_Session::pull('message'),
        ), 'auth');
    }

    public function login()
    {
        $this->verifyCsrf();
        $data = Core_Request::only(array('email', 'password'));
        $validator = $this->validate($data, array(
            'email' => 'required|email',
            'password' => 'required|min:6',
        ));

        if ($validator->fails()) {
            $this->view('auth/login', array('title'=>'Login','errors'=>$validator->all(),'flash'=>null), 'auth');
            return;
        }

        $email = trim((string)$data['email']);
        $password = (string)$data['password'];
        $user = Model_User::findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->view('auth/login', array('title'=>'Login','errors'=>array('Invalid email or password.'),'flash'=>null), 'auth');
            return;
        }
        session_regenerate_id(true);

        Core_Session::login($user);
        $this->redirect('dashboard');
    }

    public function logout()
    {
        Core_Session::forget('auth_user');
        Core_Session::flash('message', 'Logged out successfully.');
        $this->redirect('login');
    }

    public function showRegister()
{
    $this->view('auth/register', array(
        'title' => 'Register',
        'errors' => array(),
        'flash' => Core_Session::pull('message'),
        'old' => array(),
    ), 'auth');
}

public function register()
{
    $this->verifyCsrf();
    $data = Core_Request::only(array('full_name', 'email', 'password', 'password_confirm'));

    $validator = $this->validate($data, array(
        'full_name' => 'required|min:2',
        'email' => 'required|email',
        'password' => 'required|min:6',
    ));

    $errors = $validator->fails() ? $validator->all() : array();

    if ($data['password'] !== $data['password_confirm']) {
        $errors[] = 'Password confirmation does not match.';
    }

    if (Model_User::findByEmail(trim((string)$data['email']))) {
        $errors[] = 'Email is already registered.';
    }

    if (!empty($errors)) {
        $this->view('auth/register', array(
            'title' => 'Register',
            'errors' => $errors,
            'flash' => null,
            'old' => $data,
        ), 'auth');
        return;
    }

    $user = Model_User::create(
        trim((string)$data['full_name']),
        trim((string)$data['email']),
        (string)$data['password']
    );

    session_regenerate_id(true);
    Core_Session::login($user);
    $this->redirect('dashboard');
}
}
