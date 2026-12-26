<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\Category;
use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index(App $app): void
    {
        $this->requireAuth();

        $type = $this->input('type');
        $search = $this->input('search');

        // Use cached category data to avoid redundant queries
        $categoryModel = new Category();
        $categories = $categoryModel->all();

        // Identical fixed assets (same name + category) collapse into one row
        // showing the number of available units.
        $items = (new Inventory())->allGrouped($type, $search);
        // Filter categories based on what's actually used
        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['category_id']] = $cat;
        }

        $this->view('inventory/index', [
            'items' => $items,
            'categories' => $categories,
            'type' => $type,
            'search' => $search,
            'username' => $this->username(),
            'categoryMap' => $categoryMap,
        ]);
    }

    public function export(App $app): void
    {
        $this->requireAuth();

        $type = $this->input('type');
        
        // Reuse the same query without redundant category fetch
        $items = (new Inventory())->all($type);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="inventory_export.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Inv ID', 'Name', 'Category', 'Type', 'Quantity', 'Serial', 'Acquired', 'Condition', 'Description']);
        foreach ($items as $item) {
            $catName = $item['category_name'] ?? 'Unknown';
            fputcsv($out, [
                $item['inv_id'], $item['name'], $catName, $item['item_type'],
                $item['quantity'], $item['serial_number'], $item['acquisition_date'],
                $item['item_condition'], $item['description'],
            ]);
        }
        fclose($out);
        exit;
    }
}