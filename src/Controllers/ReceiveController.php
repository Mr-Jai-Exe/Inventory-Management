<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\Building;
use App\Models\Category;
use App\Models\DepartmentAsset;
use App\Models\Inventory;
use App\Models\Room;
use App\Models\TransactionHistory;

class ReceiveController extends Controller
{
    public function index(App $app): void
    {
        $this->requireAuth();

        $items = (new Inventory())->all();
        $categories = (new Category())->all();
        $buildings = (new Building())->all();
        $rooms = (new Room())->all();

        $this->view('receive/index', [
            'items' => $items,
            'categories' => $categories,
            'buildings' => $buildings,
            'rooms' => $rooms,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function store(App $app): void
    {
        $this->requireAuth();

        $name = trim($this->post('name') ?? '');
        $categoryId = (int) ($this->post('category_id') ?? 0);
        $quantity = (int) ($this->post('quantity') ?? 1);
        $serial = trim($this->post('serial_number') ?? '');
        if ($serial === '') {
            $serial = null;
        }
        $acquired = $this->post('acquisition_date') ?? date('Y-m-d');
        $condition = $this->post('item_condition') ?? 'Good';
        $description = trim($this->post('description') ?? '');
        $actionType = $this->post('action_type') ?? 'Received';

        if ($name === '' || $categoryId <= 0) {
            $this->flash('error', 'Name and category are required.');
            $this->redirect('/receive');
            return;
        }

        $invId = (new Inventory())->create([
            'name' => $name,
            'category_id' => $categoryId,
            'quantity' => $quantity,
            'serial_number' => $serial,
            'acquisition_date' => $acquired,
            'item_condition' => $condition,
            'description' => $description,
        ]);

        (new TransactionHistory())->create([
            'inv_id' => $invId,
            'item_name' => $name,
            'serial_number' => $serial,
            'action_type' => $actionType,
            'quantity' => $quantity,
            'user_id' => $this->userId(),
            'notes' => 'Received via UI',
        ]);

        $this->flash('success', 'Item received.');
        $this->redirect('/inventory');
    }
}
