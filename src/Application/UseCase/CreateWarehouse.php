<?php

namespace App\Application\UseCase;

use App\Application\DTO\CreateWarehouseInput;
use App\Application\DTO\CreateWarehouseOutput;
use App\Domain\Entity\Warehouse;
use App\Domain\Repository\WarehouseRepositoryInterface;
use App\Domain\ValueObject\Capacity;
use App\Domain\ValueObject\WarehouseId;

final class CreateWarehouse
{
    /** @var WarehouseRepositoryInterface */
    private $warehouseRepository;

    public function __construct(WarehouseRepositoryInterface $warehouseRepository)
    {
        $this->warehouseRepository = $warehouseRepository;
    }

    public function execute(CreateWarehouseInput $input)
    {
        $warehouse = new Warehouse(
            new WarehouseId($input->getId()),
            $input->getName(),
            $input->getAddress(),
            new Capacity($input->getCapacity())
        );
        $this->warehouseRepository->save($warehouse);

        return new CreateWarehouseOutput($input->getId());
    }
}
