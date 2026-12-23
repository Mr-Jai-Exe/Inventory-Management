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
}
