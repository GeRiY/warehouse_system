<?php

namespace App\Domain\Service;

use App\Domain\Entity\Warehouse;
use App\Domain\Entity\Product;
use App\Domain\ValueObject\Quantity;
use App\Domain\Exception\CapacityShortageException;
use App\Domain\Exception\StockShortageException;

final class SimpleSequentialCapacityDistributor implements CapacityDistributorInterface
{
    public function distributeAdd($warehouses, Product $product, Quantity $quantity)
    {
        $remaining = $quantity->getValue();
        foreach ($warehouses as $warehouse) {
            if ($remaining <= 0) break;
            $accepted = $warehouse->add($product, new Quantity($remaining));
            $remaining -= $accepted;
        }
        if ($remaining > 0) {
            throw new CapacityShortageException($remaining);
        }
        return $quantity->getValue();
    }

    public function distributeRemove($warehouses, Product $product, Quantity $quantity)
    {
        $remaining = $quantity->getValue();
        foreach ($warehouses as $warehouse) {
            if ($remaining <= 0) break;
            $removed = $warehouse->remove($product, new Quantity($remaining));
            $remaining -= $removed;
        }
        if ($remaining > 0) {
            throw new StockShortageException($remaining);
        }
        return $quantity->getValue();
    }
}