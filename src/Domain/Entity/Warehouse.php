<?php

namespace App\Domain\Entity;

use App\Domain\Exception\InvalidDataException;
use App\Domain\ValueObject\Capacity;
use App\Domain\ValueObject\WarehouseId;
use App\Domain\ValueObject\Quantity;

final class Warehouse
{
    /** @var WarehouseId */
    private $id;
    /** @var string */
    private $name;
    /** @var string */
    private $address;
    /** @var Capacity */
    private $capacity;
    /** @var array<string,int> */
    private $stock = [];// sku string => qty

    public function __construct(WarehouseId $id, $name, $address, Capacity $capacity)
    {
        $name = is_string($name) ? trim($name) : '';
        $address = is_string($address) ? trim($address) : '';
        if ($name === '') {
            throw new InvalidDataException('A raktár neve nem lehet üres.');
        }
        if ($address === '') {
            throw new InvalidDataException('A raktár címe nem lehet üres.');
        }
        $this->id = $id;
        $this->name = $name;
        $this->address = $address;
        $this->capacity = $capacity;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getAddress() { return $this->address; }
    public function getCapacity() { return $this->capacity; }

    public function getOccupied()
    {
        return array_sum($this->stock);
    }

    public function getFree()
    {
        return $this->capacity->getValue() - $this->getOccupied();
    }

    public function add(Product $product, Quantity $quantity)
    {
        $requestedQuantity = $quantity->getValue();
        $acceptedQuantity = min($requestedQuantity, $this->getFree());
        if ($acceptedQuantity <= 0) {
            return 0; // nem tud fogadni
        }
        $sku = (string)$product->getSku();
        $currentQuantity = isset($this->stock[$sku]) ? $this->stock[$sku] : 0;
        $this->stock[$sku] = $currentQuantity + $acceptedQuantity;
        return $acceptedQuantity;
    }

    public function remove(Product $product, Quantity $quantity)
    {
        $sku = (string)$product->getSku();
        $availableQuantity = isset($this->stock[$sku]) ? $this->stock[$sku] : 0;
        $requestedQuantity = $quantity->getValue();
        $removedQuantity = min($availableQuantity, $requestedQuantity);
        if ($removedQuantity > 0) {
            $this->stock[$sku] = $availableQuantity - $removedQuantity;
            if ($this->stock[$sku] === 0) {
                unset($this->stock[$sku]);
            }
        }
        return $removedQuantity;
    }

    public function getStockSnapshot()
    {
        return $this->stock;
    }
}