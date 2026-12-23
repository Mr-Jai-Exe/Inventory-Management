<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\DepartmentAsset;
use App\Models\Inventory;
use App\Models\TransactionHistory;

class DashboardController extends Controller
{
    public function index(App $app): void
    {
        $this->requireAuth();

        $inventory = new Inventory();
        $fixed = $inventory->countByType('Fixed Asset');
        $consumable = $inventory->countByType('Consumable');
        $assigned = count((new DepartmentAsset())->all());
        $lowStock = $inventory->lowStock();
        $recent = (new TransactionHistory())->recent(6);

        $this->view('dashboard/index', [
            'fixed' => $fixed,
            'consumable' => $consumable,
            'assigned' => $assigned,
            'lowStock' => $lowStock,
            'recent' => $recent,
            'username' => $this->username(),
            'role' => $_SESSION['role'] ?? 'user',
        ]);
    }
}
