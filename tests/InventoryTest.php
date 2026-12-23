<?php
use App\Models\Category;
use App\Models\Inventory;

class InventoryTest extends PHPUnit\Framework\TestCase
{
    public function testCountByTypeReturnsIntegers(): void
    {
        $this->assertIsInt((new Inventory())->countByType('Fixed Asset'));
        $this->assertIsInt((new Inventory())->countByType('Consumable'));
    }

    public function testCategoryItemTypes(): void
    {
        $types = array_column((new Category())->all(), 'item_type');
        $this->assertContains('Fixed Asset', $types);
        $this->assertContains('Consumable', $types);
    }

    public function testMultipleConsumablesCanShareNullSerial(): void
    {
        $inventory = new Inventory();
        $consumableCat = null;
        foreach ((new Category())->all() as $cat) {
            if ($cat['item_type'] === 'Consumable') {
                $consumableCat = $cat['category_id'];
                break;
            }
        }
        $this->assertNotNull($consumableCat);

        $id1 = $inventory->create([
            'name' => 'Consumable A',
            'category_id' => $consumableCat,
            'quantity' => 1,
            'serial_number' => null,
        ]);
        $id2 = $inventory->create([
            'name' => 'Consumable B',
            'category_id' => $consumableCat,
            'quantity' => 1,
            'serial_number' => null,
        ]);
        $this->assertNotSame($id1, $id2);
        $this->assertNotFalse($inventory->find($id1));
        $this->assertNotFalse($inventory->find($id2));
    }
}
