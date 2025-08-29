<?php

namespace App\Domain\Exception;

class StockShortageException extends DomainException
{
    /** @var int */
    private $missingQuantity;

    /**
     * @param int $missingQuantity
     * @param string $message
     */
    public function __construct($missingQuantity, $message = 'Nincs elegendő készlet a teljes mennyiség kiadásához.')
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
