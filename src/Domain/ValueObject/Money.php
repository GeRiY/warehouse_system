<?php

namespace App\Domain\ValueObject;

use App\Domain\Exception\InvalidDataException;

final class Money
{
    /** @var int */
    private $amountMinor;
    /** @var string */
    private $currency;

    public function __construct($amountMinor, $currency = 'HUF')
    {
        if (!is_int($amountMinor)) {
            $amountMinor = (int) $amountMinor;
        }
        if ($amountMinor < 0) {
            throw new InvalidDataException('Az ár nem lehet negatív.');
        }
        $currency = is_string($currency) ? strtoupper(trim($currency)) : 'HUF';
        if ($currency === '') {
            throw new InvalidDataException('A pénznem nem lehet üres.');
        }
        $this->amountMinor = $amountMinor;
        $this->currency = $currency;
    }

    public function getAmountMinor()
    {
        return $this->amountMinor;
    }

    public function getCurrency()
    {
        return $this->currency;
    }

    public function __toString()
    {
        return $this->amountMinor . ' ' . $this->currency;
    }
}