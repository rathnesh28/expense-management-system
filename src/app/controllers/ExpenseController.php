<?php

class Controller_ExpenseController extends Core_Controller
{
    public function index()
    {
        $user = auth_user();
        $expenses = $user ? Model_Expense::allByUser($user['id']) : array();

        $this->view('expenses/index', array(
            'title' => 'Expenses',
            'expenses' => $expenses,
            'flash' => Core_Session::pull('message'),
        ));
    }

    public function create()
    {
        $user = auth_user();
        $categories = Model_Category::allByUser($user['id']);

        $this->view('expenses/create', array(
            'title' => 'Add Expense',
            'categories' => $categories,
            'errors' => array(),
            'old' => array(),
        ));
    }

    public function store()
    {
        $this->verifyCsrf();
        $user = auth_user();
        $data = Core_Request::only(array('title', 'amount', 'expense_date', 'category_id'));
        $errors = $this->validateExpense($data, $user['id']);

        if (!empty($errors)) {
            $this->view('expenses/create', array(
                'title' => 'Add Expense',
                'categories' => Model_Category::allByUser($user['id']),
                'errors' => $errors,
                'old' => $data,
            ));
            return;
        }

        Model_Expense::create(
            $user['id'],
            trim((string)$data['title']),
            (float)$data['amount'],
            (string)$data['expense_date'],
            (int)$data['category_id']
        );

        Core_Session::flash('message', 'Expense added successfully.');
        $this->redirect('expenses');
    }

    public function edit()
    {
        $user = auth_user();
        $id = (int)Core_Request::input('id');
        $expense = Model_Expense::findById($id, $user['id']);

        if (!$expense) {
            Core_Session::flash('message', 'Expense not found.');
            $this->redirect('expenses');
            return;
        }

        $this->view('expenses/edit', array(
            'title' => 'Edit Expense',
            'expense' => $expense,
            'categories' => Model_Category::allByUser($user['id']),
            'errors' => array(),
        ));
    }

    public function update()
    {
        $this->verifyCsrf();
        $user = auth_user();
        $data = Core_Request::only(array('id', 'title', 'amount', 'expense_date', 'category_id'));
        $id = (int)$data['id'];
        $expense = Model_Expense::findById($id, $user['id']);

        if (!$expense) {
            Core_Session::flash('message', 'Expense not found.');
            $this->redirect('expenses');
            return;
        }

        $errors = $this->validateExpense($data, $user['id']);

        if (!empty($errors)) {
            $this->view('expenses/edit', array(
                'title' => 'Edit Expense',
                'expense' => array_merge($expense, $data),
                'categories' => Model_Category::allByUser($user['id']),
                'errors' => $errors,
            ));
            return;
        }

        Model_Expense::update(
            $id,
            $user['id'],
            trim((string)$data['title']),
            (float)$data['amount'],
            (string)$data['expense_date'],
            (int)$data['category_id']
        );

        Core_Session::flash('message', 'Expense updated successfully.');
        $this->redirect('expenses');
    }

    public function destroy()
    {
        $this->verifyCsrf();
        $user = auth_user();
        $id = (int)Core_Request::input('id');

        if (Model_Expense::delete($id, $user['id'])) {
            Core_Session::flash('message', 'Expense deleted successfully.');
        } else {
            Core_Session::flash('message', 'Expense not found.');
        }

        $this->redirect('expenses');
    }

    private function validateExpense($data, $userId)
    {
        $validator = $this->validate($data, array(
            'title' => 'required|min:2',
            'expense_date' => 'required',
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