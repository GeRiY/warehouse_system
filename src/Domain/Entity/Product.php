<?php

namespace App\Domain\Entity;

use App\Domain\ValueObject\Sku;
use App\Domain\ValueObject\Money;
use App\Domain\Exception\InvalidDataException;

abstract class Product
{
    /** @var Sku */
    protected $sku;
    /** @var string */
    protected $name;
    /** @var Money */
    protected $price;
    /** @var Brand */
    protected $brand;

    public function __construct(Sku $sku, $name, Money $price, Brand $brand)
    {
        $name = is_string($name) ? trim($name) : '';
        if ($name === '') {
            throw new InvalidDataException('A termék neve nem lehet üres.');
        }
        $this->sku = $sku;
        $this->name = $name;
        $this->price = $price;
        $this->brand = $brand;
        $this->validateSpecific();
    }

    abstract protected function validateSpecific();

    public function getSku() { return $this->sku; }
    public function getName() { return $this->name; }
    public function getPrice() { return $this->price; }
    public function getBrand() { return $this->brand; }
}