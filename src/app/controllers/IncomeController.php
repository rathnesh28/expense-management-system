<?php

class Controller_IncomeController extends Core_Controller
{
    public function index()
    {
        $user = auth_user();
        $incomes = $user ? Model_Income::allByUser($user['id']) : array();

        $this->view('incomes/index', array(
            'title' => 'Income',
            'incomes' => $incomes,
            'flash' => Core_Session::pull('message'),
        ));
    }

    public function create()
    {
        $user = auth_user();
        $categories = Model_Category::allByUser($user['id']);

        $this->view('incomes/create', array(
            'title' => 'Add Income',
            'categories' => $categories,
            'errors' => array(),
            'old' => array(),
        ));
    }

    public function store()
    {
        $this->verifyCsrf();
        $user = auth_user();
        $data = Core_Request::only(array('title', 'amount', 'income_date', 'category_id'));
        $errors = $this->validateIncome($data, $user['id']);

        if (!empty($errors)) {
            $this->view('incomes/create', array(
                'title' => 'Add Income',
                'categories' => Model_Category::allByUser($user['id']),
                'errors' => $errors,
                'old' => $data,
            ));
            return;
        }

        Model_Income::create(
            $user['id'],
            trim((string)$data['title']),
            (float)$data['amount'],
            (string)$data['income_date'],
            (int)$data['category_id']
        );

        Core_Session::flash('message', 'Income added successfully.');
        $this->redirect('incomes');
    }

    public function edit()
    {
        $user = auth_user();
        $id = (int)Core_Request::input('id');
        $income = Model_Income::findById($id, $user['id']);

        if (!$income) {
            Core_Session::flash('message', 'Income not found.');
            $this->redirect('incomes');
            return;
        }

        $this->view('incomes/edit', array(
            'title' => 'Edit Income',
            'income' => $income,
            'categories' => Model_Category::allByUser($user['id']),
            'errors' => array(),
        ));
    }

    public function update()
    {
        $this->verifyCsrf();
        $user = auth_user();
        $data = Core_Request::only(array('id', 'title', 'amount', 'income_date', 'category_id'));
        $id = (int)$data['id'];
        $income = Model_Income::findById($id, $user['id']);

        if (!$income) {
            Core_Session::flash('message', 'Income not found.');
            $this->redirect('incomes');
            return;
        }

        $errors = $this->validateIncome($data, $user['id']);

        if (!empty($errors)) {
            $this->view('incomes/edit', array(
                'title' => 'Edit Income',
                'income' => array_merge($income, $data),
                'categories' => Model_Category::allByUser($user['id']),
                'errors' => $errors,
            ));
            return;
        }

        Model_Income::update(
            $id,
            $user['id'],
            trim((string)$data['title']),
            (float)$data['amount'],
            (string)$data['income_date'],
            (int)$data['category_id']
        );

        Core_Session::flash('message', 'Income updated successfully.');
        $this->redirect('incomes');
    }

    public function destroy()
    {
        $this->verifyCsrf();
        $user = auth_user();
        $id = (int)Core_Request::input('id');

        if (Model_Income::delete($id, $user['id'])) {
            Core_Session::flash('message', 'Income deleted successfully.');
        } else {
            Core_Session::flash('message', 'Income not found.');
        }

        $this->redirect('incomes');
    }

    private function validateIncome($data, $userId)
    {
        $validator = $this->validate($data, array(
            'title' => 'required|min:2',
            'income_date' => 'required',
        ));

        $errors = $validator->fails() ? $validator->all() : array();

        if (!is_numeric($data['amount']) || (float)$data['amount'] <= 0) {
            $errors[] = 'Amount must be a number greater than 0.';
        }

        if (empty($data['category_id']) || !Model_Category::findById((int)$data['category_id'], $userId)) {
            $errors[] = 'Please select a valid category.';
        }

        return $errors;
    }
}