<?php

namespace App\Tests;

use App\Domain\Entity\Brand;
use App\Domain\Entity\FoodProduct;
use App\Domain\Entity\Warehouse;
use App\Domain\Exception\CapacityShortageException;
use App\Domain\Exception\StockShortageException;
use App\Domain\Service\SimpleSequentialCapacityDistributor;
use App\Domain\ValueObject\Capacity;
use App\Domain\ValueObject\Money;
use App\Domain\ValueObject\Quantity;
use App\Domain\ValueObject\Sku;
use App\Domain\ValueObject\WarehouseId;
use PHPUnit\Framework\TestCase;

final class CapacityDistributorTest extends TestCase
{
    public function testDistributeAddSplitsAcrossWarehouses(): void
    {
        $dist = new SimpleSequentialCapacityDistributor();
        $brand = new Brand('Primo', 3);
        $p = new FoodProduct(new Sku('FOOD-1'), 'Keksz', new Money(400), $brand, 60);
        $w1 = new Warehouse(new WarehouseId('W1'), 'W1', 'A', new Capacity(5));
        $w2 = new Warehouse(new WarehouseId('W2'), 'W2', 'B', new Capacity(10));

        $total = $dist->distributeAdd([$w1, $w2], $p, new Quantity(8));

        $this->assertSame(8, $total);
        $this->assertSame(['FOOD-1' => 5], $w1->getStockSnapshot());
        $this->assertSame(['FOOD-1' => 3], $w2->getStockSnapshot());
    }

    public function testDistributeAddThrowsCapacityShortageWithMissingQuantity(): void
    {
        $this->expectException(CapacityShortageException::class);
        $dist = new SimpleSequentialCapacityDistributor();
        $brand = new Brand('Primo', 3);
        $p = new FoodProduct(new Sku('FOOD-1'), 'Keksz', new Money(400), $brand, 60);
        $w1 = new Warehouse(new WarehouseId('W1'), 'W1', 'A', new Capacity(2));
        $w2 = new Warehouse(new WarehouseId('W2'), 'W2', 'B', new Capacity(3));

        try {
            $dist->distributeAdd([$w1, $w2], $p, new Quantity(10));
        } catch (CapacityShortageException $e) {
            $this->assertSame(5, $e->getMissingQuantity());
            throw $e;
        }
    }

    public function testDistributeRemoveAcrossWarehousesAndShortage(): void
    {
        $dist = new SimpleSequentialCapacityDistributor();
        $brand = new Brand('Primo', 3);
        $p = new FoodProduct(new Sku('FOOD-1'), 'Keksz', new Money(400), $brand, 60);
        $w1 = new Warehouse(new WarehouseId('W1'), 'W1', 'A', new Capacity(10));
        $w2 = new Warehouse(new WarehouseId('W2'), 'W2', 'B', new Capacity(10));
        $w1->add($p, new Quantity(3));
        $w2->add($p, new Quantity(4));

        $removed = $dist->distributeRemove([$w1, $w2], $p, new Quantity(6));
        $this->assertSame(6, $removed);
        $this->assertSame([], $w1->getStockSnapshot());
        $this->assertSame(['FOOD-1' => 1], $w2->getStockSnapshot());

        // shortage
        $this->expectException(StockShortageException::class);
        try {
            $dist->distributeRemove([$w1, $w2], $p, new Quantity(10));
        } catch (StockShortageException $e) {
            $this->assertSame(9, $e->getMissingQuantity());
            throw $e;
        }
    }
}
