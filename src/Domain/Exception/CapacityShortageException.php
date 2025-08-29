<?php

namespace App\Domain\Exception;

class CapacityShortageException extends DomainException
{
    /** @var int */
    private $missingQuantity;

    /**
     * @param int $missingQuantity
     * @param string $message
     */
    public function __construct($missingQuantity, $message = 'Nincs elegendő raktárkapacitás a teljes mennyiség elhelyezéséhez.')
    {
        $this->missingQuantity = (int) $missingQuantity;
        parent::__construct($message);
    }

    /**
     * @return int
     */
    public function getMissingQuantity()
    {
        return $this->missingQuantity;
    }
}
