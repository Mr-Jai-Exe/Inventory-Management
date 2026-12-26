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

        $invIdParam = $this->input('inv_id');

        // No item selected (e.g. sidebar "Distribute" nav link):
        // show an in-stock item picker with filters instead of a broken form.
        if ($invIdParam === null || $invIdParam === '') {
            $filterType = $this->input('type');
            $filterSearch = $this->input('search');

            $items = (new Inventory())->allGrouped($filterType, $filterSearch);
            $inStock = array_values(array_filter(
                $items,
                static fn (array $i): bool => (int) $i['quantity'] > 0
            ));

            $this->view('distribute/select', [
                'items' => $inStock,
                'filterType' => $filterType,
                'filterSearch' => $filterSearch,
                'username' => $this->username(),
            ]);
            return;
        }

        $invId = (int) $invIdParam;
        $inventoryModel = new Inventory();
        $item = $inventoryModel->find($invId);
        if ($item === null) {
            $this->flash('error', 'Inventory item not found.');
            $this->redirect('/inventory');
            return;
        }

        $departments = (new Department())->all();
        $rooms = (new Room())->all();

        // Fixed assets: identical same-name units form one stock row — offer
        // the individual available units (by serial) for selection.
        $units = [];
        if ($item['item_type'] === 'Fixed Asset') {
            $units = $inventoryModel->findUnits($invId);
        }
        // Total on hand across the whole same-name group — consumables may
        // be spread over duplicate rows.
        $availableTotal = $item['item_type'] === 'Fixed Asset'
            ? count($units)
            : $inventoryModel->groupAvailable($invId);

        $this->view('distribute/index', [
            'item' => $item,
            'units' => $units,
            'availableTotal' => $availableTotal,
            'departments' => $departments,
            'rooms' => $rooms,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function bulk(App $app): void
    {
        $this->requireAuth();

        $inventoryModel = new Inventory();
        $items = $inventoryModel->allGrouped();
        $inStock = array_values(array_filter(
            $items,
            static fn (array $i): bool => (int) $i['quantity'] > 0
        ));

        // Attach the available unit serials so the view can offer per-unit
        // selection for fixed assets without further queries.
        foreach ($inStock as &$row) {
            $row['unitList'] = [];
            if ($row['item_type'] === 'Fixed Asset') {
                $row['unitList'] = $inventoryModel->findUnits((int) $row['inv_id']);
            }
        }
        unset($row);

        $departments = (new Department())->all();
        $rooms = (new Room())->all();

        $this->view('distribute/bulk', [
            'items' => $inStock,
            'departments' => $departments,
            'rooms' => $rooms,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function storeBulk(App $app): void
    {
        $this->requireAuth();

        $departmentId = $this->post('department_id') ?? null;
        $roomId = $this->post('room_id') ?? null;
        $dateAssigned = $this->post('date_assigned') ?? date('Y-m-d');
        $lines = $this->post('line') ?? [];

        if ($departmentId === null || $departmentId === '') {
            $this->flash('error', 'Department is required.');
            $this->redirect('/distribute/bulk');
            return;
        }
        if (!is_array($lines) || count($lines) === 0) {
            $this->flash('error', 'Add at least one item line to distribute.');
            $this->redirect('/distribute/bulk');
            return;
        }

        $inventoryModel = new Inventory();
        $deptAssetModel = new DepartmentAsset();
        $txModel = new TransactionHistory();

        // Validate every line before touching the database — all or nothing.
        $reserved = []; // unit ids / qty already claimed by earlier lines
        $plan = [];
        foreach (array_values($lines) as $idx => $line) {
            $n = $idx + 1;
            $invId = (int) ($line['inv_id'] ?? 0);
            $qty = (int) ($line['qty'] ?? 0);
            $serials = isset($line['serials']) && is_array($line['serials'])
                ? array_values(array_filter(array_map('trim', $line['serials'])))
                : [];

            $item = $inventoryModel->find($invId);
            if ($item === null) {
                $this->flash('error', "Line {$n}: inventory item not found.");
                $this->redirect('/distribute/bulk');
                return;
            }
            if ($qty < 1) {
                $this->flash('error', "Line {$n}: quantity must be at least 1.");
                $this->redirect('/distribute/bulk');
                return;
            }

            if ($item['item_type'] === 'Fixed Asset') {
                $units = $inventoryModel->findUnits($invId);
                $bySerial = [];
                foreach ($units as $u) {
                    $bySerial[strtoupper((string) $u['serial_number'])] = $u;
                }
                if (count($serials) !== $qty) {
                    $this->flash('error', "Line {$n} ({$item['name']}): select exactly {$qty} unit(s) — tick them or scan barcodes.");
                    $this->redirect('/distribute/bulk');
                    return;
                }
                $unitIds = [];
                foreach ($serials as $serial) {
                    $u = $bySerial[strtoupper($serial)] ?? null;
                    if ($u === null) {
                        $this->flash('error', "Line {$n} ({$item['name']}): serial {$serial} is not an available unit of this item.");
                        $this->redirect('/distribute/bulk');
                        return;
                    }
                    $unitId = (int) $u['inv_id'];
                    if (isset($reserved['unit:' . $unitId])) {
                        $this->flash('error', "Line {$n} ({$item['name']}): unit {$serial} is selected on more than one line.");
                        $this->redirect('/distribute/bulk');
                        return;
                    }
                    $reserved['unit:' . $unitId] = true;
                    $unitIds[] = $unitId;
                }
                $plan[] = ['item' => $item, 'qty' => $qty, 'unitIds' => $unitIds, 'serials' => $serials];
            } else {
                // Group-level availability: same-name rows hold the stock
                // together, and two lines may pick different rows of the
                // same group.
                $gkey = 'grp:' . strtolower($item['name']) . '|' . (int) $item['category_id'];
                $available = $inventoryModel->groupAvailable($invId) - (int) ($reserved[$gkey] ?? 0);
                if ($qty > $available) {
                    $this->flash('error', "Line {$n} ({$item['name']}): only {$available} unit(s) available.");
                    $this->redirect('/distribute/bulk');
                    return;
                }
                $reserved[$gkey] = (int) ($reserved[$gkey] ?? 0) + $qty;
                $plan[] = ['item' => $item, 'qty' => $qty, 'unitIds' => [], 'serials' => []];
            }
        }

        $db = $this->app->db();
        $db->beginTransaction();
        try {
            foreach ($plan as $p) {
                $item = $p['item'];
                if ($item['item_type'] === 'Fixed Asset') {
                    foreach ($p['unitIds'] as $i => $unitId) {
                        $deptAssetModel->create([
                            'inv_id' => $unitId,
                            'asset_name' => $item['name'],
                            'serial_number' => $p['serials'][$i],
                            'department_id' => $departmentId,
                            'room_id' => $roomId,
                            'date_assigned' => $dateAssigned,
                            'category_id' => $item['category_id'],
                        ]);
                        $txModel->create([
                            'inv_id' => $unitId,
                            'item_name' => $item['name'],
                            'serial_number' => $p['serials'][$i],
                            'action_type' => 'Disbursed',
                            'quantity' => 1,
                            'user_id' => $this->userId(),
                            'notes' => 'Bulk distribution to department.',
                        ]);
                        $inventoryModel->query(
                            "UPDATE inventory SET quantity = quantity - 1 WHERE inv_id = :id",
                            [':id' => $unitId]
                        );
                    }
                } else {
                    // Draw across every same-name row holding stock.
                    $drawPlan = $inventoryModel->planDraw((int) $item['inv_id'], $p['qty']);
                    if ($drawPlan === null) {
                        throw new \RuntimeException('Insufficient stock for ' . $item['name']);
                    }
                    $primary = (int) $drawPlan[0]['inv_id'];
                    $deptAssetModel->create([
                        'inv_id' => $primary,
                        'asset_name' => $item['name'],
                        'serial_number' => null,
                        'department_id' => $departmentId,
                        'room_id' => $roomId,
                        'date_assigned' => $dateAssigned,
                        'category_id' => $item['category_id'],
                    ]);
                    $txModel->create([
                        'inv_id' => $primary,
                        'item_name' => $item['name'],
                        'serial_number' => null,
                        'action_type' => 'Disbursed',
                        'quantity' => $p['qty'],
                        'user_id' => $this->userId(),
                        'notes' => 'Bulk distribution: ' . $p['qty'] . ' unit(s) to department.',
                    ]);
                    foreach ($drawPlan as $draw) {
                        $inventoryModel->query(
                            "UPDATE inventory SET quantity = quantity - :take WHERE inv_id = :id",
                            [':take' => (int) $draw['take'], ':id' => (int) $draw['inv_id']]
                        );
                    }
                }
            }
            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        $this->flash('success', count($plan) . ' line(s) distributed to department.');
        $this->redirect('/manage');
    }

    public function store(App $app): void
    {
        $this->requireAuth();

        $invId = (int) ($this->post('inv_id') ?? 0);
        $departmentId = $this->post('department_id') ?? null;
        $roomId = $this->post('room_id') ?? null;
        $quantity = (int) ($this->post('quantity') ?? 1);
        $serialNumber = trim($this->post('serial_number') ?? '');
        $serialsIn = $this->post('serials');
        $dateAssigned = $this->post('date_assigned') ?? date('Y-m-d');

        $inventoryModel = new Inventory();
        $item = $inventoryModel->find($invId);
        if ($item === null) {
            $this->flash('error', 'Inventory item not found.');
            $this->redirect('/inventory');
            return;
        }

        if ($departmentId === null || $departmentId === '') {
            $this->flash('error', 'Department is required.');
            $this->redirect('/distribute?inv_id=' . $invId);
            return;
        }

        $deptAssetModel = new DepartmentAsset();
        $txModel = new TransactionHistory();

        if ($item['item_type'] === 'Fixed Asset') {
            // Fixed assets: the user picks exactly which units go out — by
            // ticking serials or scanning barcodes. Each unit is its own
            // inventory row (grouped under one name in stock views).
            $units = $inventoryModel->findUnits($invId);
            $bySerial = [];
            foreach ($units as $u) {
                $bySerial[strtoupper((string) $u['serial_number'])] = $u;
            }

            $serials = is_array($serialsIn)
                ? array_values(array_filter(array_map('trim', $serialsIn)))
                : array_values(array_filter(array_map('trim', explode(',', $serialNumber))));
            $serials = array_values(array_unique(array_map('strtoupper', $serials)));

            if ($quantity < 1 || $quantity > count($units)) {
                $this->flash('error', 'Invalid quantity — ' . count($units) . ' unit(s) available.');
                $this->redirect('/distribute?inv_id=' . $invId);
                return;
            }
            if (count($serials) !== $quantity) {
                $this->flash('error', 'Select exactly ' . $quantity . ' unit(s) — tick serials or scan barcodes.');
                $this->redirect('/distribute?inv_id=' . $invId);
                return;
            }
            foreach ($serials as $serial) {
                if (!isset($bySerial[$serial])) {
                    $this->flash('error', 'Serial ' . $serial . ' is not an available unit of this item.');
                    $this->redirect('/distribute?inv_id=' . $invId);
                    return;
                }
            }

            $db = $this->app->db();
            $db->beginTransaction();
            try {
                foreach ($serials as $serial) {
                    $unit = $bySerial[$serial];
                    $deptAssetModel->create([
                        'inv_id' => (int) $unit['inv_id'],
                        'asset_name' => $item['name'],
                        'serial_number' => $unit['serial_number'],
                        'department_id' => $departmentId,
                        'room_id' => $roomId,
                        'date_assigned' => $dateAssigned,
                        'category_id' => $item['category_id'],
                    ]);
                    $txModel->create([
                        'inv_id' => (int) $unit['inv_id'],
                        'item_name' => $item['name'],
                        'serial_number' => $unit['serial_number'],
                        'action_type' => 'Disbursed',
                        'quantity' => 1,
                        'user_id' => $this->userId(),
                        'notes' => 'Distributed to department.',
                    ]);
                    $inventoryModel->query(
                        "UPDATE inventory SET quantity = quantity - 1 WHERE inv_id = :id",
                        [':id' => (int) $unit['inv_id']]
                    );
                }
                $db->commit();
            } catch (\Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $e;
            }

            $this->flash('success', count($serials) . ' unit(s) distributed to department.');
            $this->redirect('/inventory');
            return;
        }

        // Consumables / others: quantity-based, no serials. Stock may be
        // spread over several same-name rows — draw across the whole group,
        // oldest rows first.
        $available = $inventoryModel->groupAvailable($invId);
        if ($quantity < 1 || $quantity > $available) {
            $this->flash('error', 'Invalid quantity — ' . $available . ' unit(s) available.');
            $this->redirect('/distribute?inv_id=' . $invId);
            return;
        }
        $drawPlan = $inventoryModel->planDraw($invId, $quantity);
        if ($drawPlan === null) {
            $this->flash('error', 'Insufficient stock to draw ' . $quantity . ' unit(s).');
            $this->redirect('/distribute?inv_id=' . $invId);
            return;
        }

        $db = $this->app->db();
        $db->beginTransaction();
        try {
            $primary = (int) $drawPlan[0]['inv_id'];
            $deptAssetModel->create([
                'inv_id' => $primary,
                'asset_name' => $item['name'],
                'serial_number' => null,
                'department_id' => $departmentId,
                'room_id' => $roomId,
                'date_assigned' => $dateAssigned,
                'category_id' => $item['category_id'],
            ]);
            $txModel->create([
                'inv_id' => $primary,
                'item_name' => $item['name'],
                'serial_number' => null,
                'action_type' => 'Disbursed',
                'quantity' => $quantity,
                'user_id' => $this->userId(),
                'notes' => 'Distributed ' . $quantity . ' unit(s) to department.',
            ]);

            foreach ($drawPlan as $draw) {
                $inventoryModel->query(
                    "UPDATE inventory SET quantity = quantity - :take WHERE inv_id = :id",
                    [':take' => (int) $draw['take'], ':id' => (int) $draw['inv_id']]
                );
            }

            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        $this->flash('success', 'Item distributed to department.');
        $this->redirect('/inventory');
    }
}
