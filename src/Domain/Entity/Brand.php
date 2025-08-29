<?php

namespace App\Domain\Entity;

use App\Domain\Exception\InvalidDataException;

final class Brand
{
    /** @var string */
    private $name;
    /** @var int */
    private $quality;

    public function __construct($name, $quality)
    {
        $name = is_string($name) ? trim($name) : '';
        if ($name === '') {
            throw new InvalidDataException('A márkanév nem lehet üres.');
        }
        $quality = (int) $quality;
        if ($quality < 1 || $quality > 5) {
            throw new InvalidDataException('A minőségkategóriának 1 és 5 közé kell esnie.');
        }
        $this->name = $name;
        $this->quality = $quality;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getQuality()
    {
        return $this->quality;
    }
}