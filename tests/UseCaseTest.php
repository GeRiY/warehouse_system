<?php

namespace App\Tests;

use App\Application\DTO\AddStockInput;
use App\Application\DTO\CreateWarehouseInput;
use App\Application\DTO\RemoveStockInput;
use App\Domain\Exception\UnknownProductException;
use App\Domain\Exception\InvalidDataException;
use App\Infrastructure\Bootstrap\Bootstrap;
use PHPUnit\Framework\TestCase;

final class UseCaseTest extends TestCase
{
    private function bootstrap(): Bootstrap
    {
        $configFile = __DIR__ . '/../src/Infrastructure/Config/data.php';
        return new Bootstrap($configFile);
    }

    public function testCreateAndListWarehouses(): void
    {
        $bootstrap = $this->bootstrap();
        // initially two warehouses from config
        $list = $bootstrap->listWarehouses()->execute();
        $this->assertCount(2, $list->getItems());

        // create new
        $bootstrap->createWarehouse()->execute(new CreateWarehouseInput('W3', 'Új', 'Cím 3', 5));
        $list2 = $bootstrap->listWarehouses()->execute();
        $this->assertCount(3, $list2->getItems());
    }

    public function testAddRemoveAndExceptions(): void
    {
        $bootstrap = $this->bootstrap();
        // success add: should split between warehouses depending on free capacity
        $added = $bootstrap->addStock()->execute(new AddStockInput('FOOD-001', 4));
        $this->assertSame(4, $added);

        // remove success across warehouses
        $removed = $bootstrap->removeStock()->execute(new RemoveStockInput('FOOD-001', 2));
        $this->assertSame(2, $removed);

        // unknown product exception on add
        $this->expectException(UnknownProductException::class);
        $bootstrap->addStock()->execute(new AddStockInput('UNKNOWN', 1));
    }

    public function testInvalidQuantityInUseCase(): void
    {
        $bootstrap = $this->bootstrap();
        // Quantity 0 should throw InvalidDataException from VO
        $this->expectException(InvalidDataException::class);
        $bootstrap->addStock()->execute(new AddStockInput('FOOD-001', 0));
    }
}
