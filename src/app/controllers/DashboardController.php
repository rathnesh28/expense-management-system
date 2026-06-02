<?php

class Controller_DashboardController extends Core_Controller
{
    public function welcome()
    {
        $this->redirect('login');
    }

    public function index()
    {
        $user = auth_user();
        $userId = $user ? (int)$user['id'] : 0;
    
        $totalIncome = Model_Income::totalByUser($userId);
        $totalExpenses = Model_Expense::totalByUser($userId);
        $monthIncome = Model_Income::totalThisMonthByUser($userId);
        $monthExpenses = Model_Expense::totalThisMonthByUser($userId);
    
        $categoryChart = Model_Expense::totalsByCategory($userId);
        $monthlyChart = Model_Expense::monthlyTotals($userId, 6);
    
        $this->view('dashboard/index', array(
            'title' => 'Dashboard',
            'user' => $user,
            'totalIncome' => $totalIncome,
            'totalExpenses' => $totalExpenses,
            'monthIncome' => $monthIncome,
            'monthExpenses' => $monthExpenses,
            'balance' => $totalIncome - $totalExpenses,
            'monthBalance' => $monthIncome - $monthExpenses,
            'categoryCount' => Model_Category::countByUser($userId),
            'categoryChart' => $categoryChart,
            'monthlyChart' => $monthlyChart,
            'categoryLabels' => array_column($categoryChart, 'label'),
            'categoryValues' => array_map('floatval', array_column($categoryChart, 'total')),
            'monthLabels' => array_column($monthlyChart, 'label'),
            'monthValues' => array_map('floatval', array_column($monthlyChart, 'total')),
        ));
    }
}
