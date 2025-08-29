<?php

namespace App\Application\UseCase;

use App\Application\DTO\RemoveStockInput;
use App\Domain\Exception\UnknownProductException;
use App\Domain\Repository\ProductCatalogInterface;
use App\Domain\Repository\WarehouseRepositoryInterface;
use App\Domain\Service\CapacityDistributorInterface;
use App\Domain\ValueObject\Quantity;
use App\Domain\ValueObject\Sku;

final class RemoveStock
{
    /** @var ProductCatalogInterface */
    private $productCatalog;
    /** @var WarehouseRepositoryInterface */
    private $warehouseRepository;
    /** @var CapacityDistributorInterface */
    private $distributor;

    public function __construct(
        ProductCatalogInterface $productCatalog,
        WarehouseRepositoryInterface $warehouseRepository,
        CapacityDistributorInterface $distributor
    ) {
        $this->productCatalog = $productCatalog;
        $this->warehouseRepository = $warehouseRepository;
        $this->distributor = $distributor;
    }

    /**
     * @return int total quantity removed (equals requested on success)
     * @throws UnknownProductException
     */
    public function execute(RemoveStockInput $input)
    {
        $sku = new Sku($input->getSku());
        $product = $this->productCatalog->get($sku);
        if ($product === null) {
            throw new UnknownProductException('Ismeretlen termék: '.$input->getSku());
        }

        // Quantity validates positive value; throws InvalidDataException if not.
        $quantity = new Quantity($input->getQuantity());

        return $this->distributor->distributeRemove($this->warehouseRepository->all(), $product, $quantity);
    }
}
