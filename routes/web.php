<?php

declare(strict_types=1);

use App\App;

/**
 * Route definitions.
 * Controllers are instantiated lazily below to keep the router simple.
 */

$app->get('/', fn(App $app) => $app->redirect('/dashboard'));
$app->get('/dashboard', [\App\Controllers\DashboardController::class, 'index']);
$app->get('/login', [\App\Controllers\AuthController::class, 'login']);
$app->post('/login', [\App\Controllers\AuthController::class, 'doLogin']);
$app->get('/register', [\App\Controllers\AuthController::class, 'register']);
$app->post('/register', [\App\Controllers\AuthController::class, 'doRegister']);
$app->get('/forgot-password', [\App\Controllers\AuthController::class, 'forgot']);
$app->post('/forgot-password', [\App\Controllers\AuthController::class, 'doForgot']);
$app->get('/logout', [\App\Controllers\AuthController::class, 'logout']);

// Profile & Settings
$app->get('/profile', [\App\Controllers\ProfileController::class, 'index']);
$app->get('/settings', [\App\Controllers\SettingsController::class, 'index']);

// Help & credits
$app->get('/help', [\App\Controllers\HelpController::class, 'faq']);
$app->get('/credits', [\App\Controllers\HelpController::class, 'credits']);

// Inventory
$app->get('/inventory', [\App\Controllers\InventoryController::class, 'index']);
$app->get('/inventory/export', [\App\Controllers\InventoryController::class, 'export']);

// Receive
$app->get('/receive', [\App\Controllers\ReceiveController::class, 'index']);
$app->post('/receive', [\App\Controllers\ReceiveController::class, 'store']);

// Manage (disburse / transfer / condemn)
$app->get('/manage', [\App\Controllers\ManageController::class, 'index']);
$app->post('/manage/disburse', [\App\Controllers\ManageController::class, 'disburse']);
$app->post('/manage/transfer', [\App\Controllers\ManageController::class, 'transfer']);
$app->post('/manage/condemn', [\App\Controllers\ManageController::class, 'condemn']);
$app->get('/manage/disbursed', [\App\Controllers\ManageController::class, 'disbursed']);
$app->get('/manage/condemned', [\App\Controllers\ManageController::class, 'condemned']);

// Transactions
$app->get('/transactions', [\App\Controllers\TransactionController::class, 'index']);
$app->get('/transactions/export', [\App\Controllers\TransactionController::class, 'export']);

// Category / reference data
$app->get('/category', [\App\Controllers\CategoryController::class, 'index']);
$app->post('/category', [\App\Controllers\CategoryController::class, 'store']);

// Admin
$app->get('/admin/users', [\App\Controllers\AdminController::class, 'users']);
$app->post('/admin/users', [\App\Controllers\AdminController::class, 'storeUser']);
$app->post('/admin/users/password', [\App\Controllers\AdminController::class, 'changePassword']);
$app->post('/admin/users/delete', [\App\Controllers\AdminController::class, 'deleteUser']);

// Distribute (inventory → department/room)
$app->get('/distribute', [\App\Controllers\DistributeController::class, 'index']);
$app->post('/distribute', [\App\Controllers\DistributeController::class, 'store']);
$app->get('/distribute/bulk', [\App\Controllers\DistributeController::class, 'bulk']);
$app->post('/distribute/bulk', [\App\Controllers\DistributeController::class, 'storeBulk']);

// Admin codes (one-time registration / password reset codes)
$app->get('/admin/codes', [\App\Controllers\AdminController::class, 'codes']);
$app->post('/admin/codes/generate', [\App\Controllers\AdminController::class, 'generateCode']);
$app->post('/admin/codes/delete', [\App\Controllers\AdminController::class, 'deleteCode']);

$app->get('/admin/codegen', [\App\Controllers\AdminController::class, 'codegen']);
$app->post('/admin/codegen', [\App\Controllers\AdminController::class, 'doCodegen']);
