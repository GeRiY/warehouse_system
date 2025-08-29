<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Repository\WarehouseRepositoryInterface;
use App\Domain\Entity\Warehouse;
use App\Domain\ValueObject\WarehouseId;

final class InMemoryWarehouseRepository implements WarehouseRepositoryInterface
{
    /** @var array<string,Warehouse> */
    private $data = [];

    public function save(Warehouse $warehouse)
    {
        $this->data[(string)$warehouse->getId()] = $warehouse;
    }

    public function find(WarehouseId $id)
    {
        $key = (string)$id;
        return isset($this->data[$key]) ? $this->data[$key] : null;
    }

    public function all()
    {
        return array_values($this->data);
    }
}