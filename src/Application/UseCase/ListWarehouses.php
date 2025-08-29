<?php

namespace App\Application\UseCase;

use App\Application\DTO\ListWarehousesOutput;
use App\Application\DTO\WarehouseView;
use App\Domain\Repository\WarehouseRepositoryInterface;

final class ListWarehouses
{
    /** @var WarehouseRepositoryInterface */
    private $warehouseRepository;

    public function __construct(WarehouseRepositoryInterface $warehouseRepository)
    {
        $this->warehouseRepository = $warehouseRepository;
    }

    public function execute()
    {
        $items = [];
        foreach ($this->warehouseRepository->all() as $w) {
            $items[] = new WarehouseView(
                (string)$w->getId(),
                $w->getName(),
                $w->getAddress(),
                $w->getCapacity()->getValue(),
                $w->getOccupied(),
                $w->getFree(),
                $w->getStockSnapshot()
            );
        }
        return new ListWarehousesOutput($items);
    }
}
