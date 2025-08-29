<?php

namespace App\Domain\Entity;

use App\Domain\Exception\InvalidDataException;
use App\Domain\ValueObject\Sku;
use App\Domain\ValueObject\Money;

final class ElectronicProduct extends Product
{
    /** @var int */
    private $warrantyMonths;

    public function __construct(Sku $sku, $name, Money $price, Brand $brand, $warrantyMonths)
    {
        $this->warrantyMonths = (int) $warrantyMonths;
        parent::__construct($sku, $name, $price, $brand);
    }

    protected function validateSpecific()
    {
        if ($this->warrantyMonths < 0) {
            throw new InvalidDataException('A garancia hónapok nem lehetnek negatívak.');
        }
    }

    public function getWarrantyMonths()
    {
        return $this->warrantyMonths;
    }
}