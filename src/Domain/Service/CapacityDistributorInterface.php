<?php

namespace App\Domain\Service;

use App\Domain\Entity\Warehouse;
use App\Domain\Entity\Product;
use App\Domain\ValueObject\Quantity;

interface CapacityDistributorInterface
{
    /**
     * @param Warehouse[] $warehouses prioritized order
     * @return int actually added total
     */
    public function distributeAdd($warehouses, Product $product, Quantity $quantity);

    /**
     * @param Warehouse[] $warehouses prioritized order
     * @return int actually removed total
     */
    public function distributeRemove($warehouses, Product $product, Quantity $quantity);
}