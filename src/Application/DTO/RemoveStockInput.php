<?php

namespace App\Application\DTO;

final class RemoveStockInput
{
    /** @var string */
    private $sku;
    /** @var int */
    private $quantity;

    public function __construct($sku, $quantity)
    {
        $this->sku = (string)$sku;
        $this->quantity = (int)$quantity;
    }

    public function getSku() { return $this->sku; }
    public function getQuantity() { return $this->quantity; }
}
