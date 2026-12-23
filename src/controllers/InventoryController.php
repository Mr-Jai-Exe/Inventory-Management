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
        $items = (new Inventory())->all($type, $search);
        $categories = (new Category())->all();

        $this->view('inventory/index', [
            'items' => $items,
            'categories' => $categories,
            'type' => $type,
            'search' => $search,
            'username' => $this->username(),
        ]);
    }

    public function export(App $app): void
    {
        $this->requireAuth();

        $type = $this->input('type');
        $items = (new Inventory())->all($type);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="inventory_export.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Inv ID', 'Name', 'Category', 'Type', 'Quantity', 'Serial', 'Acquired', 'Condition', 'Description']);
        foreach ($items as $item) {
            fputcsv($out, [
                $item['inv_id'], $item['name'], $item['category_name'], $item['item_type'],
                $item['quantity'], $item['serial_number'], $item['acquisition_date'],
                $item['item_condition'], $item['description'],
            ]);
        }
        fclose($out);
        exit;
    }
}
