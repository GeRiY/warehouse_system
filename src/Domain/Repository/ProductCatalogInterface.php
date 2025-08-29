<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Product;
use App\Domain\ValueObject\Sku;

interface ProductCatalogInterface
{
    /** @return void */
    public function add(Product $product);

    /** @return Product|null */
    public function get(Sku $sku);

    /** @return Product[] */
    public function all();
}