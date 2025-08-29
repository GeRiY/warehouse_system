<?php

namespace App\Application\DTO;

final class ListWarehousesOutput
{
    /** @var WarehouseView[] */
    private $items;

    /**
     * @param WarehouseView[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * @return WarehouseView[]
     */
    public function getItems()
    {
        return $this->items;
    }
}
