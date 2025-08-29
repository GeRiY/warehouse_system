<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Repository\ProductCatalogInterface;
use App\Domain\Entity\Product;
use App\Domain\ValueObject\Sku;

final class InMemoryProductCatalog implements ProductCatalogInterface
{
    /** @var array<string,Product> */
    private $data = [];

    public function add(Product $product)
    {
        $this->data[(string)$product->getSku()] = $product;
    }

    public function get(Sku $sku)
    {
        $key = (string)$sku;
        return isset($this->data[$key]) ? $this->data[$key] : null;
    }

    public function all()
    {
        return array_values($this->data);
    }
}