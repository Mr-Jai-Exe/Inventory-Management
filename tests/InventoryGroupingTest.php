<?php

use App\Models\Category;
use App\Models\Inventory;

class InventoryGroupingTest extends PHPUnit\Framework\TestCase
{
    private static array $cleanupIds = [];

    public static function tearDownAfterClass(): void
    {
        $inventory = new Inventory();
        foreach (self::$cleanupIds as $id) {
            $inventory->delete((int) $id);
        }
    }

    private function fixedAssetCategory(): int
    {
        foreach ((new Category())->all() as $cat) {
            if ($cat['item_type'] === 'Fixed Asset') {
                return (int) $cat['category_id'];
            }
        }
        $this->fail('No Fixed Asset category seeded.');
    }

    private function consumableCategory(): int
    {
        foreach ((new Category())->all() as $cat) {
            if ($cat['item_type'] === 'Consumable') {
                return (int) $cat['category_id'];
            }
        }
        $this->fail('No Consumable category seeded.');
    }

    private function uniqueName(string $prefix): string
    {
        return $prefix . '-' . bin2hex(random_bytes(4));
    }

    public function testIdenticalFixedAssetsGroupIntoOneRowWithQuantity(): void
    {
        $inventory = new Inventory();
        $categoryId = $this->fixedAssetCategory();
        $name = $this->uniqueName('GroupTest Laptop');

        $a = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 1,
            'serial_number' => 'GT-A-' . bin2hex(random_bytes(3)),
        ]);
        $b = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 1,
            'serial_number' => 'GT-B-' . bin2hex(random_bytes(3)),
        ]);
        $c = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 1,
            'serial_number' => 'GT-C-' . bin2hex(random_bytes(3)),
        ]);
        self::$cleanupIds = array_merge(self::$cleanupIds, [$a, $b, $c]);

        $grouped = $inventory->allGrouped();
        $rows = array_values(array_filter($grouped, fn ($r) => $r['name'] === $name));

        // Three serialized units of the same name must appear as ONE row.
        $this->assertCount(1, $rows);
        $this->assertSame(3, (int) $rows[0]['quantity']);
        $this->assertSame(3, (int) $rows[0]['units']);
        $this->assertSame('Fixed Asset', $rows[0]['item_type']);

        // The available unit serials must be listed for distribution picks.
        $serials = explode(',', (string) $rows[0]['serial_number']);
        $this->assertCount(3, $serials);
        foreach ($serials as $s) {
            $this->assertStringStartsWith('GT-', trim($s));
        }
    }

    public function testDistributedUnitsAreExcludedFromGroupQuantity(): void
    {
        $inventory = new Inventory();
        $categoryId = $this->fixedAssetCategory();
        $name = $this->uniqueName('GroupTest Desk');

        $u1 = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 1,
            'serial_number' => 'GT-D-' . bin2hex(random_bytes(3)),
        ]);
        $u2 = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 1,
            'serial_number' => 'GT-E-' . bin2hex(random_bytes(3)),
        ]);
        self::$cleanupIds = array_merge(self::$cleanupIds, [$u1, $u2]);

        // Simulate one unit being distributed (row decremented to 0).
        $inventory->update((int) $u2, ['quantity' => 0]);

        $grouped = $inventory->allGrouped();
        $rows = array_values(array_filter($grouped, fn ($r) => $r['name'] === $name));
        $this->assertCount(1, $rows);
        $this->assertSame(1, (int) $rows[0]['quantity']);
        $serials = explode(',', (string) $rows[0]['serial_number']);
        $this->assertCount(1, $serials, 'Only the in-store unit serial should be selectable.');
        $this->assertStringStartsWith('GT-D-', trim($serials[0]));
    }

    public function testIdenticalConsumablesGroupIntoOneRowWithCombinedQuantity(): void
    {
        $inventory = new Inventory();
        $categoryId = $this->consumableCategory();
        $name = $this->uniqueName('GroupTest Paper');

        // Duplicate rows of the same consumable — the situation found in
        // existing databases that must display and draw as one line.
        $a = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 10,
            'serial_number' => null,
        ]);
        $b = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 15,
            'serial_number' => null,
        ]);
        self::$cleanupIds = array_merge(self::$cleanupIds, [$a, $b]);

        $grouped = $inventory->allGrouped();
        $rows = array_values(array_filter($grouped, fn ($r) => $r['name'] === $name));
        $this->assertCount(1, $rows, 'Duplicate consumable rows must collapse into one stock line.');
        $this->assertSame('Consumable', $rows[0]['item_type']);
        $this->assertSame(25, (int) $rows[0]['quantity']);
        $this->assertSame(2, (int) $rows[0]['units']);

        // A distinct consumable name stays its own row.
        $other = $inventory->create([
            'name' => $name . ' XL', 'category_id' => $categoryId, 'quantity' => 3,
            'serial_number' => null,
        ]);
        self::$cleanupIds[] = $other;
        $grouped = $inventory->allGrouped();
        $rows = array_values(array_filter($grouped, fn ($r) => $r['name'] === $name . ' XL'));
        $this->assertCount(1, $rows);
        $this->assertSame(1, (int) $rows[0]['units']);
        $this->assertSame(3, (int) $rows[0]['quantity']);
    }

    public function testGroupAvailableSumsAcrossDuplicateRows(): void
    {
        $inventory = new Inventory();
        $categoryId = $this->consumableCategory();
        $name = $this->uniqueName('GroupTest Toner');

        $a = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 4,
            'serial_number' => null,
        ]);
        $b = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 6,
            'serial_number' => null,
        ]);
        self::$cleanupIds = array_merge(self::$cleanupIds, [$a, $b]);

        $this->assertSame(10, $inventory->groupAvailable((int) $a));
        $this->assertSame(10, $inventory->groupAvailable((int) $b));
    }

    public function testPlanDrawSpansDuplicateRowsOldestFirst(): void
    {
        $inventory = new Inventory();
        $categoryId = $this->consumableCategory();
        $name = $this->uniqueName('GroupTest Ink');

        $a = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 2,
            'serial_number' => null,
        ]);
        $b = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 3,
            'serial_number' => null,
        ]);
        self::$cleanupIds = array_merge(self::$cleanupIds, [$a, $b]);

        // Draw 3: drain the first row (2), take 1 from the second.
        $plan = $inventory->planDraw((int) $a, 3);
        $this->assertNotNull($plan);
        $this->assertCount(2, $plan);
        $this->assertSame([(int) $a, 2], [(int) $plan[0]['inv_id'], (int) $plan[0]['take']]);
        $this->assertSame([(int) $b, 1], [(int) $plan[1]['inv_id'], (int) $plan[1]['take']]);

        // Draw 2: single row covers it.
        $plan = $inventory->planDraw((int) $a, 2);
        $this->assertNotNull($plan);
        $this->assertCount(1, $plan);
        $this->assertSame((int) $a, (int) $plan[0]['inv_id']);

        // Draw 6: the whole group only holds 5.
        $this->assertNull($inventory->planDraw((int) $a, 6));
    }

    public function testFindRowByNameAndCategoryMatchesCaseInsensitively(): void
    {
        $inventory = new Inventory();
        $categoryId = $this->consumableCategory();
        $name = $this->uniqueName('GroupTest Staples');

        $id = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 5,
            'serial_number' => null,
        ]);
        self::$cleanupIds[] = $id;

        $found = $inventory->findRowByNameAndCategory(strtoupper($name), $categoryId);
        $this->assertNotNull($found);
        $this->assertSame((int) $id, (int) $found['inv_id']);

        // Different category → no match (identity is name + category).
        $otherCat = $this->fixedAssetCategory();
        $this->assertNull($inventory->findRowByNameAndCategory($name, $otherCat));
    }

    public function testFindUnitsReturnsOnlyAvailableUnitsOfTheGroup(): void
    {
        $inventory = new Inventory();
        $categoryId = $this->fixedAssetCategory();
        $name = $this->uniqueName('GroupTest Unit');

        $u1 = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 1,
            'serial_number' => 'GT-U1-' . bin2hex(random_bytes(3)),
        ]);
        $u2 = $inventory->create([
            'name' => $name, 'category_id' => $categoryId, 'quantity' => 1,
            'serial_number' => 'GT-U2-' . bin2hex(random_bytes(3)),
        ]);
        self::$cleanupIds = array_merge(self::$cleanupIds, [$u1, $u2]);
        $inventory->update((int) $u2, ['quantity' => 0]);

        $units = $inventory->findUnits((int) $u1);
        $this->assertCount(1, $units);
        $this->assertSame((int) $u1, (int) $units[0]['inv_id']);
        $this->assertStringStartsWith('GT-U1-', (string) $units[0]['serial_number']);
    }

    public function testTypeFilterOnGroupedListing(): void
    {
        $inventory = new Inventory();
        $fixed = $inventory->allGrouped('Fixed Asset');
        $consumable = $inventory->allGrouped('Consumable');

        foreach ($fixed as $row) {
            $this->assertSame('Fixed Asset', $row['item_type']);
        }
        foreach ($consumable as $row) {
            $this->assertSame('Consumable', $row['item_type']);
        }
    }
}
