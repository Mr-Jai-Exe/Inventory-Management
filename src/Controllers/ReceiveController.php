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
        $acquired = $this->post('acquisition_date') ?? date('Y-m-d');
        $condition = $this->post('item_condition') ?? 'Good';
        $description = trim($this->post('description') ?? '');
        $actionType = $this->post('action_type') ?? 'Received';

        if ($name === '' || $categoryId <= 0) {
            $this->flash('error', 'Name and category are required.');
            $this->redirect('/receive');
            return;
        }

        $catModel = new \App\Models\Category();
        $category = $catModel->find($categoryId);
        if ($category === null) {
            $this->flash('error', 'Invalid category.');
            $this->redirect('/receive');
            return;
        }
        $isFixedAsset = $category['item_type'] === 'Fixed Asset';

        $inventoryModel = new \App\Models\Inventory();
        $txModel = new \App\Models\TransactionHistory();

        $db = $this->app->db();
        $db->beginTransaction();
        try {
            if ($isFixedAsset) {
                // Fixed assets: one inventory record per serial number.
                $serials = [];
                $i = 1;
                while (isset($_POST['serial_' . $i])) {
                    $s = trim($_POST['serial_' . $i] ?? '');
                    if ($s !== '') {
                        $serials[] = $s;
                    }
                    $i++;
                }
                if (count($serials) === 0) {
                    $db->rollBack();
                    $this->flash('error', 'At least one serial number is required for fixed assets.');
                    $this->redirect('/receive');
                    return;
                }
                if (count(array_unique($serials)) !== count($serials)) {
                    $db->rollBack();
                    $this->flash('error', 'Serial numbers must be unique.');
                    $this->redirect('/receive');
                    return;
                }
                $quantity = count($serials);

                foreach ($serials as $serial) {
                    $invId = $inventoryModel->create([
                        'name' => $name,
                        'category_id' => $categoryId,
                        'quantity' => 1,
                        'serial_number' => $serial,
                        'acquisition_date' => $acquired,
                        'item_condition' => $condition,
                        'description' => $description,
                    ]);
                    $txModel->create([
                        'inv_id' => $invId,
                        'item_name' => $name,
                        'serial_number' => $serial,
                        'action_type' => $actionType,
                        'quantity' => 1,
                        'user_id' => $this->userId(),
                        'notes' => 'Received via UI',
                    ]);
                }
            } else {
                // Consumables / others: serial number not applicable.
                $serial = null;
                $invId = $inventoryModel->create([
                    'name' => $name,
                    'category_id' => $categoryId,
                    'quantity' => $quantity,
                    'serial_number' => $serial,
                    'acquisition_date' => $acquired,
                    'item_condition' => $condition,
                    'description' => $description,
                ]);
                $txModel->create([
                    'inv_id' => $invId,
                    'item_name' => $name,
                    'serial_number' => $serial,
                    'action_type' => $actionType,
                    'quantity' => $quantity,
                    'user_id' => $this->userId(),
                    'notes' => 'Received via UI',
                ]);
            }

            $db->commit();
        } catch (\Exception $e) {
            $db->rollBack();
            throw $e;
        }

        $this->flash('success', 'Item received.');
        $this->redirect('/inventory');
    }
}
