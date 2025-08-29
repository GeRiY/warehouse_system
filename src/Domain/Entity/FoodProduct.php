<?php

namespace App\Domain\Entity;

use App\Domain\Exception\InvalidDataException;
use App\Domain\ValueObject\Sku;
use App\Domain\ValueObject\Money;

final class FoodProduct extends Product
{
    /** @var int */
    private $shelfLifeDays; // szavatossági napok

    public function __construct(Sku $sku, $name, Money $price, Brand $brand, $shelfLifeDays)
    {
        $this->shelfLifeDays = (int) $shelfLifeDays;
        parent::__construct($sku, $name, $price, $brand);
    }

    protected function validateSpecific()
    {
        if ($this->shelfLifeDays <= 0) {
            throw new InvalidDataException('A szavatossági időnek pozitívnak kell lennie (napok).');
        }
    }

    public function getShelfLifeDays()
    {
        return $this->shelfLifeDays;
    }
}