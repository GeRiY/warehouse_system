<?php

namespace App\Application\DTO;

final class WarehouseView
{
    /** @var string */
    private $id;
    /** @var string */
    private $name;
    /** @var string */
    private $address;
    /** @var int */
    private $capacity;
    /** @var int */
    private $occupied;
    /** @var int */
    private $free;
    /** @var array<string,int> */
    private $stock;

    /**
     * @param array<string,int> $stock
     */
    public function __construct($id, $name, $address, $capacity, $occupied, $free, array $stock)
    {
        $this->id = (string)$id;
        $this->name = (string)$name;
        $this->address = (string)$address;
        $this->capacity = (int)$capacity;
        $this->occupied = (int)$occupied;
        $this->free = (int)$free;
        $this->stock = $stock;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getAddress() { return $this->address; }
    public function getCapacity() { return $this->capacity; }
    public function getOccupied() { return $this->occupied; }
    public function getFree() { return $this->free; }
    /** @return array<string,int> */
    public function getStock() { return $this->stock; }
}
