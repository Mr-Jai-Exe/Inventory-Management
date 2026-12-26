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

        $db = $this->app->db();

        // Filters: department, item type, and name/serial search.
        $filterDept = $this->input('department');
        $filterType = $this->input('type');
        $filterSearch = $this->input('search');

        $sql = "
            SELECT da.*, d.department_name, r.room_name, c.item_type, c.category_name
            FROM department_assets da
            LEFT JOIN departments d ON da.department_id = d.department_id
            LEFT JOIN rooms r ON da.room_id = r.room_id
            LEFT JOIN category c ON da.category_id = c.category_id
            WHERE da.status = 'assigned'
        ";
        $params = [];
        if ($filterDept !== null && $filterDept !== '') {
            $sql .= " AND da.department_id = :dept";
            $params[':dept'] = (int) $filterDept;
        }
        if ($filterType !== null && $filterType !== '') {
            $sql .= " AND c.item_type = :type";
            $params[':type'] = $filterType;
        }
        if ($filterSearch !== null && $filterSearch !== '') {
            $sql .= " AND (da.asset_name LIKE :search OR da.serial_number LIKE :search)";
            $params[':search'] = '%' . $filterSearch . '%';
        }
        $sql .= " ORDER BY da.date_assigned DESC";

        // Get assigned assets in one prepared query with department/room/type info
        $assets = (new DepartmentAsset())->query($sql, $params)->fetchAll();
        $buildings = (new Building())->all();
        $rooms = (new Room())->all();
        $departments = (new Department())->all();

        // Count disbursed with single query
        $disbursedCount = (int) $db->query("SELECT COUNT(*) FROM department_assets WHERE status='disbursed'")->fetchColumn();

        $this->view('manage/index', [
            'assets' => $assets,
            'buildings' => $buildings,
            'rooms' => $rooms,
            'departments' => $departments,
            'disbursedCount' => $disbursedCount,
            'filterDept' => $filterDept,
            'filterType' => $filterType,
            'filterSearch' => $filterSearch,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function disbursed(App $app): void
    {
        $this->requireAuth();

        $db = $this->app->db();
        $history = $db->query("
            SELECT da.*, d.department_name, r.room_name, u.username AS disbursed_by_name
            FROM department_assets da
            LEFT JOIN departments d ON da.department_id = d.department_id
            LEFT JOIN rooms r ON da.room_id = r.room_id
            LEFT JOIN users u ON da.disbursed_by = u.id
            WHERE da.status = 'disbursed'
            ORDER BY da.disbursed_at DESC
        ")->fetchAll();

        $this->view('manage/disbursed', [
            'history' => $history,
            'username' => $this->username(),
        ]);
    }

    public function disburse(App $app): void
    {
        $this->requireAuth();

        $deptAssetId = (int) ($this->post('dept_asset_id') ?? 0);
        $assetModel = new DepartmentAsset();
        $asset = $assetModel->find($deptAssetId);
        if ($asset === null) {
            $this->flash('error', 'Asset not found.');
            $this->redirect('/manage');
            return;
        }
        if ($asset['status'] === 'disbursed') {
            $this->flash('error', 'Asset already disbursed.');
            $this->redirect('/manage');
            return;
        }

        $now = date('Y-m-d H:i:s');
        $userId = $this->userId();

        // Update in a single transaction-like operation
        $db = $this->app->db();
        $db->beginTransaction();
        try {
            $assetModel->query(
                "UPDATE department_assets
                 SET status = 'disbursed', disbursed_at = :da, disbursed_by = :ub
                 WHERE dept_asset_id = :id",
                [':da' => $now, ':ub' => $userId, ':id' => $deptAssetId]
            );

            (new TransactionHistory())->create([
                'inv_id' => $asset['inv_id'],
                'item_name' => $asset['asset_name'],
                'serial_number' => $asset['serial_number'],
                'action_type' => 'Disbursed',
                'quantity' => 1,
                'user_id' => $userId,
                'notes' => 'Asset disbursed.',
            ]);

            $db->commit();
        } catch (\Exception $e) {
            $db->rollBack();
            throw $e;
        }

        $this->flash('success', 'Asset disbursed.');
        $this->redirect('/manage');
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

        $assetModel = new DepartmentAsset();
        $asset = $assetModel->find($deptAssetId);
        if ($asset === null) {
            $this->flash('error', 'Asset not found.');
            $this->redirect('/manage');
            return;
        }

        // Condemn is a fixed-asset write-off. Consumables are written off by
        // quantity through disburse instead.
        $category = $asset['category_id'] !== null
            ? (new \App\Models\Category())->find((int) $asset['category_id'])
            : null;
        if ($category === null || $category['item_type'] !== 'Fixed Asset') {
            $this->flash('error', 'Only fixed assets can be condemned.');
            $this->redirect('/manage');
            return;
        }

        $db = $this->app->db();
        $db->beginTransaction();
        try {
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

            $assetModel->delete($deptAssetId);

            (new TransactionHistory())->create([
                'item_name' => $asset['asset_name'],
                'serial_number' => $asset['serial_number'],
                'action_type' => 'Condemned',
                'quantity' => 1,
                'user_id' => $this->userId(),
                'notes' => $reason,
            ]);

            $db->commit();
        } catch (\Exception $e) {
            $db->rollBack();
            throw $e;
        }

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

        if ($departmentId === null || $roomId === null) {
            $this->flash('error', 'Please select both department and room.');
            $this->redirect('/manage');
            return;
        }

        $assetModel = new DepartmentAsset();
        $asset = $assetModel->find($deptAssetId);
        if ($asset === null) {
            $this->flash('error', 'Asset not found.');
            $this->redirect('/manage');
            return;
        }

        $db = $this->app->db();
        $db->beginTransaction();
        try {
            $assetModel->query(
                "UPDATE department_assets SET department_id = :d, room_id = :r, date_assigned = :da
                 WHERE dept_asset_id = :id AND status = 'assigned'",
                [':d' => $departmentId, ':r' => $roomId, ':da' => $dateAssigned, ':id' => $deptAssetId]
            );

            (new TransactionHistory())->create([
                'inv_id' => $asset['inv_id'],
                'item_name' => $asset['asset_name'],
                'serial_number' => $asset['serial_number'],
                'action_type' => $actionType,
                'quantity' => 1,
                'user_id' => $this->userId(),
                'notes' => 'Moved to dept ' . $departmentId . ' / room ' . $roomId,
            ]);

            $db->commit();
        } catch (\Exception $e) {
            $db->rollBack();
            throw $e;
        }

        $this->flash('success', 'Asset ' . strtolower($actionType) . '.');
        $this->redirect('/manage');
    }
}
