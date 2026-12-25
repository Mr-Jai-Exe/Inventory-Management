<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\Category;
use App\Models\DepartmentAsset;
use App\Models\Inventory;
use App\Models\TransactionHistory;

class DashboardController extends Controller
{
    public function index(App $app): void
    {
        $this->requireAuth();

        // Cache reference data using the database helper
        $inventory = new Inventory();
        $fixed = $inventory->countByType('Fixed Asset');
        $consumable = $inventory->countByType('Consumable');

        $departmentAssetModel = new DepartmentAsset();
        $assigned = count($departmentAssetModel->all());

        $inventoryModel = new Inventory();
        $lowStock = $inventoryModel->lowStock();

        $transactionHistory = new TransactionHistory();
        $recent = $transactionHistory->recent(6);

        // Get all categories once for reference
        $categoryModel = new Category();
        $categories = $categoryModel->all();
        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['category_id']] = $cat;
        }

        $this->view('dashboard/index', [
            'fixed' => $fixed,
            'consumable' => $consumable,
            'assigned' => $assigned,
            'lowStock' => $lowStock,
            'recent' => $recent,
            'username' => $this->username(),
            'role' => $_SESSION['role'] ?? 'user',
            'categories' => $categories,
            'categoryMap' => $categoryMap,
        ]);
    }
}
