<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\Building;
use App\Models\CondemnedAsset;
use App\Models\Department;
use App\Models\DepartmentAsset;
use App\Models\Inventory;
use App\Models\Room;
use App\Models\TransactionHistory;

class ManageController extends Controller
{
    public function index(App $app): void
    {
        $this->requireAuth();

        $assets = (new DepartmentAsset())->all();
        $buildings = (new Building())->all();
        $rooms = (new Room())->all();
        $departments = (new Department())->all();

        $this->view('manage/index', [
            'assets' => $assets,
            'buildings' => $buildings,
            'rooms' => $rooms,
            'departments' => $departments,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function disburse(App $app): void
    {
        $this->requireAuth();
        $this->moveAsset('Disbursed');
    }

    public function transfer(App $app): void
    {
        $this->requireAuth();
        $this->moveAsset('Reassigned');
    }

    public function condemn(App $app): void
    {
        $this->requireAuth();

        $deptAssetId = (int) ($this->post('dept_asset_id') ?? 0);
        $reason = trim($this->post('reason') ?? '');
        $permittedBy = trim($this->post('permitted_by') ?? $this->username());

        $asset = (new DepartmentAsset())->find($deptAssetId);
        if ($asset === false) {
            $this->flash('error', 'Asset not found.');
            $this->redirect('/manage');
            return;
        }

        (new CondemnedAsset())->create([
            'dept_asset_id' => $deptAssetId,
            'asset_name' => $asset['asset_name'],
            'serial_number' => $asset['serial_number'],
            'department_id' => $asset['department_id'],
            'room_id' => $asset['room_id'],
            'reason' => $reason,
            'permitted_by' => $permittedBy,
            'status' => 'Under Review',
        ]);
        (new DepartmentAsset())->delete($deptAssetId);

        (new TransactionHistory())->create([
            'item_name' => $asset['asset_name'],
            'serial_number' => $asset['serial_number'],
            'action_type' => 'Condemned',
            'quantity' => 1,
            'user_id' => $this->userId(),
            'notes' => $reason,
        ]);

        $this->flash('success', 'Asset condemned.');
        $this->redirect('/manage');
    }

    public function condemned(App $app): void
    {
        $this->requireAuth();

        $history = (new CondemnedAsset())->all();
        $this->view('manage/condemned', [
            'history' => $history,
            'username' => $this->username(),
        ]);
    }

    private function moveAsset(string $actionType): void
    {
        $deptAssetId = (int) ($this->post('dept_asset_id') ?? 0);
        $departmentId = $this->post('department_id') ?? null;
        $roomId = $this->post('room_id') ?? null;
        $dateAssigned = $this->post('date_assigned') ?? date('Y-m-d');

        $asset = (new DepartmentAsset())->find($deptAssetId);
        if ($asset === false) {
            $this->flash('error', 'Asset not found.');
            $this->redirect('/manage');
            return;
        }

        (new DepartmentAsset())->query(
            "UPDATE department_assets SET department_id = :d, room_id = :r, date_assigned = :da
             WHERE dept_asset_id = :id",
            [':d' => $departmentId, ':r' => $roomId, ':da' => $dateAssigned, ':id' => $deptAssetId]
        );

        (new TransactionHistory())->create([
            'inv_id' => $asset['inv_id'],
            'item_name' => $asset['asset_name'],
            'serial_number' => $asset['serial_number'],
            'action_type' => $actionType,
            'quantity' => 1,
            'user_id' => $this->userId(),
            'notes' => 'Moved to dept ' . ($departmentId ?? '-') . ' / room ' . ($roomId ?? '-'),
        ]);

        $this->flash('success', 'Asset ' . strtolower($actionType) . '.');
        $this->redirect('/manage');
    }
}
