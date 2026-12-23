<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\Department;
use App\Models\DepartmentAsset;
use App\Models\Inventory;
use App\Models\Room;
use App\Models\TransactionHistory;

class DistributeController extends Controller
{
    public function index(App $app): void
    {
        $this->requireAuth();

        $invId = (int) ($this->input('inv_id') ?? 0);
        $item = (new Inventory())->find($invId);
        if ($item === false) {
            $this->flash('error', 'Inventory item not found.');
            $this->redirect('/inventory');
            return;
        }

        $departments = (new Department())->all();
        $rooms = (new Room())->all();

        $this->view('distribute/index', [
            'item' => $item,
            'departments' => $departments,
            'rooms' => $rooms,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function store(App $app): void
    {
        $this->requireAuth();

        $invId = (int) ($this->post('inv_id') ?? 0);
        $departmentId = $this->post('department_id') ?? null;
        $roomId = $this->post('room_id') ?? null;
        $quantity = (int) ($this->post('quantity') ?? 1);
        $serialNumber = trim($this->post('serial_number') ?? '');
        $dateAssigned = $this->post('date_assigned') ?? date('Y-m-d');

        $item = (new Inventory())->find($invId);
        if ($item === false) {
            $this->flash('error', 'Inventory item not found.');
            $this->redirect('/inventory');
            return;
        }

        if ($departmentId === null) {
            $this->flash('error', 'Department is required.');
            $this->redirect('/distribute?inv_id=' . $invId);
            return;
        }
        if ($quantity < 1 || $quantity > (int) $item['quantity']) {
            $this->flash('error', 'Invalid quantity.');
            $this->redirect('/distribute?inv_id=' . $invId);
            return;
        }

        $isFixedAsset = $item['item_type'] === 'Fixed Asset';
        if ($isFixedAsset && $serialNumber === '') {
            $this->flash('error', 'Serial number is required for fixed assets.');
            $this->redirect('/distribute?inv_id=' . $invId);
            return;
        }

        $deptAssetModel = new DepartmentAsset();
        $inventoryModel = new Inventory();
        $txModel = new TransactionHistory();

        if ($isFixedAsset) {
            $serials = array_filter(array_map('trim', explode(',', $serialNumber)));
            if (count($serials) !== $quantity) {
                $this->flash('error', 'Provide exactly ' . $quantity . ' serial number(s) separated by commas.');
                $this->redirect('/distribute?inv_id=' . $invId);
                return;
            }
            foreach ($serials as $serial) {
                $deptAssetModel->create([
                    'inv_id' => $invId,
                    'asset_name' => $item['name'],
                    'serial_number' => $serial,
                    'department_id' => $departmentId,
                    'room_id' => $roomId,
                    'date_assigned' => $dateAssigned,
                    'category_id' => $item['category_id'],
                ]);
                $txModel->create([
                    'inv_id' => $invId,
                    'item_name' => $item['name'],
                    'serial_number' => $serial,
                    'action_type' => 'Disbursed',
                    'quantity' => 1,
                    'user_id' => $this->userId(),
                    'notes' => 'Distributed to department.',
                ]);
            }
            $newQty = (int) $item['quantity'] - $quantity;
            $inventoryModel->update($invId, ['quantity' => $newQty]);
        } else {
            $deptAssetModel->create([
                'inv_id' => $invId,
                'asset_name' => $item['name'],
                'serial_number' => null,
                'department_id' => $departmentId,
                'room_id' => $roomId,
                'date_assigned' => $dateAssigned,
                'category_id' => $item['category_id'],
            ]);
            $txModel->create([
                'inv_id' => $invId,
                'item_name' => $item['name'],
                'serial_number' => null,
                'action_type' => 'Disbursed',
                'quantity' => $quantity,
                'user_id' => $this->userId(),
                'notes' => 'Distributed ' . $quantity . ' unit(s) to department.',
            ]);
            $newQty = (int) $item['quantity'] - $quantity;
            $inventoryModel->update($invId, ['quantity' => $newQty]);
        }

        $this->flash('success', 'Item distributed to department.');
        $this->redirect('/inventory');
    }
}
