<?php

namespace App\Domain\ValueObject;

use App\Domain\Exception\InvalidDataException;

final class Sku
{
    /** @var string */
    private $value;

    public function __construct($value)
    {
        $value = is_string($value) ? trim($value) : '';
        if ($value === '') {
            throw new InvalidDataException('A cikkszám nem lehet üres.');
        }
        $this->value = strtoupper($value);
    }

    public function __toString()
    {
        return $this->value;
    }

    public function equals(Sku $other)
    {
        return (string)$this === (string)$other;
    }
}