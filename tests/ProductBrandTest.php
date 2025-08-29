<?php

namespace App\Tests;

use App\Domain\Entity\Brand;
use App\Domain\Entity\ElectronicProduct;
use App\Domain\Entity\FoodProduct;
use App\Domain\Entity\HouseholdProduct;
use App\Domain\Exception\InvalidDataException;
use App\Domain\ValueObject\Money;
use App\Domain\ValueObject\Sku;
use PHPUnit\Framework\TestCase;

final class ProductBrandTest extends TestCase
{
    public function testBrandValidation(): void
    {
        $this->expectException(InvalidDataException::class);
        new Brand('', 3);
    }

    public function testBrandQualityRange(): void
    {
        $this->expectException(InvalidDataException::class);
        new Brand('X', 6);
    }

    public function testFoodProductShelfLifeMustBePositive(): void
    {
        $this->expectException(InvalidDataException::class);
        $brand = new Brand('B', 3);
        new FoodProduct(new Sku('F1'), 'Food', new Money(100), $brand, 0);
    }

    public function testElectronicProductWarrantyCannotBeNegative(): void
    {
        $this->expectException(InvalidDataException::class);
        $brand = new Brand('B', 3);
        new ElectronicProduct(new Sku('E1'), 'Gadget', new Money(1000), $brand, -1);
    }

    public function testHouseholdProductVolumeMustBePositive(): void
    {
        $this->expectException(InvalidDataException::class);
        $brand = new Brand('B', 3);
        new HouseholdProduct(new Sku('H1'), 'Bucket', new Money(500), $brand, 0);
    }
}
