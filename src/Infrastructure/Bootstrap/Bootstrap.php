<?php

namespace App\Infrastructure\Bootstrap;

use App\Application\UseCase\AddStock;
use App\Application\UseCase\CreateWarehouse;
use App\Application\UseCase\ListWarehouses;
use App\Application\UseCase\RemoveStock;
use App\Domain\Entity\Brand;
use App\Domain\Entity\ElectronicProduct;
use App\Domain\Entity\FoodProduct;
use App\Domain\Entity\HouseholdProduct;
use App\Domain\Entity\Warehouse;
use App\Domain\Repository\ProductCatalogInterface;
use App\Domain\Repository\WarehouseRepositoryInterface;
use App\Domain\Service\CapacityDistributorInterface;
use App\Domain\Service\SimpleSequentialCapacityDistributor;
use App\Domain\ValueObject\Capacity;
use App\Domain\ValueObject\Money;
use App\Domain\ValueObject\Quantity;
use App\Domain\ValueObject\Sku;
use App\Domain\ValueObject\WarehouseId;
use App\Infrastructure\Config\ConfigLoader;
use App\Infrastructure\Persistence\InMemoryProductCatalog;
use App\Infrastructure\Persistence\InMemoryWarehouseRepository;

final class Bootstrap
{
    /** @var array */
    private $config;
    /** @var ProductCatalogInterface */
    private $productCatalog;
    /** @var WarehouseRepositoryInterface */
    private $warehouseRepository;
    /** @var CapacityDistributorInterface */
    private $distributor;

    /** @var CreateWarehouse */
    private $ucCreateWarehouse;
    /** @var ListWarehouses */
    private $ucListWarehouses;
    /** @var AddStock */
    private $ucAddStock;
    /** @var RemoveStock */
    private $ucRemoveStock;

    public function __construct($configFilePath)
    {
        $loader = new ConfigLoader();
        $ext = strtolower(pathinfo($configFilePath, PATHINFO_EXTENSION));
        if ($ext === 'php') {
            $this->config = $loader->loadFromPhp($configFilePath);
        } elseif ($ext === 'json') {
            $this->config = $loader->loadFromJson($configFilePath);
        } else {
            throw new \InvalidArgumentException('Ismeretlen config kiterjesztés: ' . $ext);
        }

        $this->productCatalog = new InMemoryProductCatalog();
        $this->warehouseRepository = new InMemoryWarehouseRepository();
        $this->distributor = new SimpleSequentialCapacityDistributor();

        $this->buildBrandsAndProducts();
        $this->buildWarehouses();
        $this->wireUseCases();
    }

    private function buildBrandsAndProducts()
    {
        $brands = [];
        $brandList = isset($this->config['brands']) ? $this->config['brands'] : [];
        foreach ($brandList as $brandConfig) {
            $name = isset($brandConfig['name']) ? $brandConfig['name'] : '';
            $quality = isset($brandConfig['quality']) ? $brandConfig['quality'] : 0;
            $brand = new Brand($name, $quality);
            $brands[$brand->getName()] = $brand;
        }

        $productList = isset($this->config['products']) ? $this->config['products'] : [];
        foreach ($productList as $productConfig) {
            $type = strtolower(isset($productConfig['type']) ? $productConfig['type'] : '');
            $brandName = isset($productConfig['brand']) ? $productConfig['brand'] : '';
            if (!isset($brands[$brandName])) {
                throw new \RuntimeException('Ismeretlen márka a konfigurációban: ' . $brandName);
            }
            $brand = $brands[$brandName];
            $sku = new Sku(isset($productConfig['sku']) ? $productConfig['sku'] : '');
            $name = isset($productConfig['name']) ? $productConfig['name'] : '';
            $price = new Money(isset($productConfig['price']) ? $productConfig['price'] : 0);
            $attributes = isset($productConfig['attributes']) && is_array($productConfig['attributes']) ? $productConfig['attributes'] : [];

            $product = $this->createProductByType($type, $sku, $name, $price, $brand, $attributes);
            $this->productCatalog->add($product);
        }
    }

    /**
     * @param array $attributes
     */
    private function createProductByType($type, Sku $sku, $name, Money $price, Brand $brand, array $attributes)
    {
        switch ($type) {
            case 'food':
                $shelfLifeDays = isset($attributes['shelfLifeDays']) ? $attributes['shelfLifeDays'] : 0;
                return new FoodProduct($sku, $name, $price, $brand, $shelfLifeDays);
            case 'electronic':
                $warrantyMonths = isset($attributes['warrantyMonths']) ? $attributes['warrantyMonths'] : 0;
                return new ElectronicProduct($sku, $name, $price, $brand, $warrantyMonths);
            case 'household':
                $volumeLiters = isset($attributes['volumeLiters']) ? $attributes['volumeLiters'] : 0;
                return new HouseholdProduct($sku, $name, $price, $brand, $volumeLiters);
            default:
                throw new \RuntimeException('Ismeretlen terméktípus: ' . $type);
        }
    }

    private function buildWarehouses()
    {
        $warehouseList = isset($this->config['warehouses']) ? $this->config['warehouses'] : [];
        foreach ($warehouseList as $warehouseConfig) {
            $id = isset($warehouseConfig['id']) ? $warehouseConfig['id'] : '';
            $name = isset($warehouseConfig['name']) ? $warehouseConfig['name'] : '';
            $address = isset($warehouseConfig['address']) ? $warehouseConfig['address'] : '';
            $capacity = isset($warehouseConfig['capacity']) ? $warehouseConfig['capacity'] : 0;

            $warehouse = new Warehouse(
                new WarehouseId($id),
                $name,
                $address,
                new Capacity($capacity)
            );

            // initial stock per warehouse (optional)
            $stockItems = isset($warehouseConfig['stock']) && is_array($warehouseConfig['stock']) ? $warehouseConfig['stock'] : [];
            foreach ($stockItems as $item) {
                $sku = new Sku(isset($item['sku']) ? $item['sku'] : '');
                $quantity = new Quantity(isset($item['quantity']) ? $item['quantity'] : 0);
                $product = $this->productCatalog->get($sku);
                if ($product === null) {
                    throw new \RuntimeException('Ismeretlen termék a kezdő készletben: ' . (string)$sku);
                }
                // add directly to this warehouse respecting capacity
                $warehouse->add($product, $quantity);
            }

            $this->warehouseRepository->save($warehouse);
        }
    }

    private function wireUseCases()
    {
        $this->ucCreateWarehouse = new CreateWarehouse($this->warehouseRepository);
        $this->ucListWarehouses = new ListWarehouses($this->warehouseRepository);
        $this->ucAddStock = new AddStock($this->productCatalog, $this->warehouseRepository, $this->distributor);
        $this->ucRemoveStock = new RemoveStock($this->productCatalog, $this->warehouseRepository, $this->distributor);
    }

    // Expose services
    public function getProductCatalog() { return $this->productCatalog; }
    public function getWarehouseRepository() { return $this->warehouseRepository; }
    public function getDistributor() { return $this->distributor; }

    // Expose use cases
    public function createWarehouse() { return $this->ucCreateWarehouse; }
    public function listWarehouses() { return $this->ucListWarehouses; }
    public function addStock() { return $this->ucAddStock; }
    public function removeStock() { return $this->ucRemoveStock; }
}
