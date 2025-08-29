<?php

namespace App\Domain\Entity;

use App\Domain\Exception\InvalidDataException;
use App\Domain\ValueObject\Sku;
use App\Domain\ValueObject\Money;

final class HouseholdProduct extends Product
{
    /** @var float */
    private $volumeLiters; // űrtartalom literben

    public function __construct(Sku $sku, $name, Money $price, Brand $brand, $volumeLiters)
    {
        $this->volumeLiters = (float) $volumeLiters;
        parent::__construct($sku, $name, $price, $brand);
    }

    protected function validateSpecific()
    {
        if ($this->volumeLiters <= 0) {
            throw new InvalidDataException('Az űrtartalomnak pozitívnak kell lennie literben.');
        }
    }

    public function getVolumeLiters()
    {
        return $this->volumeLiters;
    }
}