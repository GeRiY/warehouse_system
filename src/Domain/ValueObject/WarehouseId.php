<?php

namespace App\Domain\ValueObject;

use App\Domain\Exception\InvalidDataException;

final class WarehouseId
{
    /** @var string */
    private $value;

    public function __construct($value)
    {
        $value = is_string($value) ? trim($value) : '';
        if ($value === '') {
            throw new InvalidDataException('A raktár azonosító nem lehet üres.');
        }
        $this->value = $value;
    }

    public function __toString()
    {
        return $this->value;
    }

    public function equals(WarehouseId $other)
    {
        return (string)$this === (string)$other;
    }
}