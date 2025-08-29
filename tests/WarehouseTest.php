<?php

namespace App\Tests;

use App\Domain\Entity\Brand;
use App\Domain\Entity\FoodProduct;
use App\Domain\Entity\Warehouse;
use App\Domain\Exception\InvalidDataException;
use App\Domain\ValueObject\Capacity;
use App\Domain\ValueObject\Money;
use App\Domain\ValueObject\Quantity;
use App\Domain\ValueObject\Sku;
use App\Domain\ValueObject\WarehouseId;
use PHPUnit\Framework\TestCase;

final class WarehouseTest extends TestCase
{
    public function testAddFitsCompletelyAndUpdatesState(): void
    {
        $brand = new Brand('Primo', 3);
        $product = new FoodProduct(new Sku('FOOD-A'), 'Keksz', new Money(499), $brand, 90);
        $warehouse = new Warehouse(new WarehouseId('W1'), 'Raktár', 'Cím 1', new Capacity(10));

        $added = $warehouse->add($product, new Quantity(7));

        $this->assertSame(7, $added);
        $this->assertSame(7, $warehouse->getOccupied());
        $this->assertSame(3, $warehouse->getFree());
        $this->assertSame(['FOOD-A' => 7], $warehouse->getStockSnapshot());
    }

    public function testAddPartiallyWhenCapacityInsufficient(): void
    {
        $brand = new Brand('Primo', 3);
        $product = new FoodProduct(new Sku('FOOD-A'), 'Keksz', new Money(499), $brand, 90);
        $warehouse = new Warehouse(new WarehouseId('W1'), 'Raktár', 'Cím 1', new Capacity(5));

        $added = $warehouse->add($product, new Quantity(8));

        $this->assertSame(5, $added, 'Warehouse can only accept free capacity');
        $this->assertSame(5, $warehouse->getOccupied());
        $this->assertSame(0, $warehouse->getFree());
    }

    public function testRemoveCannotGoNegative(): void
    {
        $brand = new Brand('Primo', 3);
        $product = new FoodProduct(new Sku('FOOD-A'), 'Keksz', new Money(499), $brand, 90);
        $warehouse = new Warehouse(new WarehouseId('W1'), 'Raktár', 'Cím 1', new Capacity(5));

        $warehouse->add($product, new Quantity(3));
        $removed = $warehouse->remove($product, new Quantity(10));

        $this->assertSame(3, $removed);
        $this->assertSame(0, $warehouse->getOccupied());
        $this->assertSame(5, $warehouse->getFree());
        $this->assertSame([], $warehouse->getStockSnapshot());
    }

    public function testInvalidQuantityThrows(): void
    {
        $this->expectException(InvalidDataException::class);
        new Quantity(0);
    }
}
