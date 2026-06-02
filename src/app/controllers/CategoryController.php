<?php

class Controller_CategoryController extends Core_Controller
{
    public function index()
    {
        $user = auth_user();
        $categories = $user ? Model_Category::allByUser($user['id']) : array();

        $this->view('categories/index', array(
            'title' => 'Categories',
            'categories' => $categories,
            'errors' => array(),
            'flash' => Core_Session::pull('message'),
            'old' => array(),
        ));
    }

    public function store()
    {
        $user = auth_user();
        if (!$user) {
            $this->redirect('login');
            return;
        }

        $this->verifyCsrf();
        $data = Core_Request::only(array('name'));
        $validator = $this->validate($data, array(
            'name' => 'required|min:2',
        ));

        if ($validator->fails()) {
            $categories = Model_Category::allByUser($user['id']);

            $this->view('categories/index', array(
                'title' => 'Categories',
                'categories' => $categories,
                'errors' => $validator->all(),
                'flash' => null,
                'old' => $data,
            ));
            return;
        }

        Model_Category::create($user['id'], trim((string)$data['name']));

        Core_Session::flash('message', 'Category added successfully.');
        $this->redirect('categories');
    }
}