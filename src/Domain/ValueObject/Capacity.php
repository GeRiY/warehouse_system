<?php

namespace App\Domain\ValueObject;

use App\Domain\Exception\InvalidDataException;

final class Capacity
{
    /** @var int */
    private $value;

    public function __construct($value)
    {
        $value = (int) $value;
        if ($value <= 0) {
            throw new InvalidDataException('A kapacitásnak pozitív egésznek kell lennie.');
        }
        $this->value = $value;
    }

    public function getValue()
    {
        return $this->value;
    }
}