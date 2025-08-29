#!/usr/bin/env php
<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Domain\Service\SimpleSequentialCapacityDistributor;
use App\Domain\ValueObject\Sku;
use App\Domain\ValueObject\Quantity;
use App\Domain\Exception\CapacityShortageException;
use App\Domain\Exception\StockShortageException;
use App\Infrastructure\Bootstrap\Bootstrap;

// Bootstrap from config (PHP). You can switch to JSON if needed.
$configFile = __DIR__ . '/../src/Infrastructure/Config/data.php';
$bootstrap = new Bootstrap($configFile);

$catalog = $bootstrap->getProductCatalog();
$warehouses = $bootstrap->getWarehouseRepository();
$dist = $bootstrap->getDistributor();

function printState($warehouses) {
    foreach ($warehouses->all() as $w) {
        echo "- ".$w->getName()." (".$w->getAddress()."): foglalt=".$w->getOccupied()." / kapacitás=".$w->getCapacity()->getValue()." szabad=".$w->getFree()."\n";
        foreach ($w->getStockSnapshot() as $sku => $qty) {
            echo "    * $sku: $qty\n";
        }
    }
}

// Resolve products from catalog by SKU
$p1 = $catalog->get(new Sku('FOOD-001'));
$p2 = $catalog->get(new Sku('ELEC-100'));
$p3 = $catalog->get(new Sku('HOME-777'));

echo "1) Hozzáadás normál eset (szétosztás több raktárba)\n";
$dist->distributeAdd($warehouses->all(), $p1, new Quantity(8)); // 8 keksz
$dist->distributeAdd($warehouses->all(), $p2, new Quantity(6)); // 6 töltő
printState($warehouses);

echo "\n2) Hozzáadás kapacitás hiánnyal\n";
try {
    $dist->distributeAdd($warehouses->all(), $p3, new Quantity(10)); // nem fér el teljesen
} catch (CapacityShortageException $e) {
    echo "Várt kivétel: ".$e->getMessage()."; hiányzó mennyiség=".$e->getMissingQuantity()."\n";
}
printState($warehouses);

echo "\n3) Kivétel több raktárból\n";
try {
    $dist->distributeRemove($warehouses->all(), $p1, new Quantity(5));
    echo "Kivétel sikeres.\n";
} catch (StockShortageException $e) {
    echo "Nem várt készlethiány: ".$e->getMissingQuantity()."\n";
}
printState($warehouses);
