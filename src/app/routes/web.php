<?php

return array(
    
    array('GET', '/', array('Controller_DashboardController', 'welcome'), array('Middleware_GuestMiddleware')),
    array('GET', '/login', array('Controller_AuthController', 'showLogin'), array('Middleware_GuestMiddleware')),
    array('POST', '/login', array('Controller_AuthController', 'login'), array('Middleware_GuestMiddleware')),
    array('POST', '/logout', array('Controller_AuthController', 'logout'), array('Middleware_AuthMiddleware')),
    array('GET', '/dashboard', array('Controller_DashboardController', 'index'), array('Middleware_AuthMiddleware')),
    array('GET', '/expenses', array('Controller_ExpenseController', 'index'), array('Middleware_AuthMiddleware')),
    array('GET', '/register', array('Controller_AuthController', 'showRegister'), array('Middleware_GuestMiddleware')),
    array('POST', '/register', array('Controller_AuthController', 'register'), array('Middleware_GuestMiddleware')),
    array('GET', '/categories', array('Controller_CategoryController', 'index'), array('Middleware_AuthMiddleware')),
    array('POST', '/categories', array('Controller_CategoryController', 'store'), array('Middleware_AuthMiddleware')),
    array('GET', '/expenses/create', array('Controller_ExpenseController', 'create'), array('Middleware_AuthMiddleware')),
array('POST', '/expenses', array('Controller_ExpenseController', 'store'), array('Middleware_AuthMiddleware')),
array('GET', '/expenses/edit', array('Controller_ExpenseController', 'edit'), array('Middleware_AuthMiddleware')),
array('POST', '/expenses/update', array('Controller_ExpenseController', 'update'), array('Middleware_AuthMiddleware')),
array('POST', '/expenses/delete', array('Controller_ExpenseController', 'destroy'), array('Middleware_AuthMiddleware')),
array('GET', '/incomes', array('Controller_IncomeController', 'index'), array('Middleware_AuthMiddleware')),
array('GET', '/incomes/create', array('Controller_IncomeController', 'create'), array('Middleware_AuthMiddleware')),
array('POST', '/incomes', array('Controller_IncomeController', 'store'), array('Middleware_AuthMiddleware')),
array('GET', '/incomes/edit', array('Controller_IncomeController', 'edit'), array('Middleware_AuthMiddleware')),
array('POST', '/incomes/update', array('Controller_IncomeController', 'update'), array('Middleware_AuthMiddleware')),
array('POST', '/incomes/delete', array('Controller_IncomeController', 'destroy'), array('Middleware_AuthMiddleware')),



);
