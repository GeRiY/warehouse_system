<?php

namespace App\Application\DTO;

final class CreateWarehouseInput
{
    /** @var string */
    private $id;
    /** @var string */
    private $name;
    /** @var string */
    private $address;
    /** @var int */
    private $capacity;

    public function __construct($id, $name, $address, $capacity)
    {
        $this->id = (string)$id;
        $this->name = (string)$name;
        $this->address = (string)$address;
        $this->capacity = (int)$capacity;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getAddress() { return $this->address; }
    public function getCapacity() { return $this->capacity; }
}
