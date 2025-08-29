<?php

namespace App\Application\DTO;

final class CreateWarehouseOutput
{
    /** @var string */
    private $id;

    public function __construct($id)
    {
        $this->id = (string)$id;
    }

    public function getId()
    {
        return $this->id;
    }
}
