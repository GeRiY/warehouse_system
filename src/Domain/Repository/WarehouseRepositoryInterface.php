<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Warehouse;
use App\Domain\ValueObject\WarehouseId;

interface WarehouseRepositoryInterface
{
    /** @return void */
    public function save(Warehouse $warehouse);

    /** @return Warehouse|null */
    public function find(WarehouseId $id);

    /** @return Warehouse[] */
    public function all();
}