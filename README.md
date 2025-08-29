# Raktárkészlet-kezelő (mini)

Ez a projekt egy tiszta OOP, PSR-4 szerinti, egyszerű raktárkezelő rendszer prototípusa PHP 8.4-hez.

## Követelmények
- PHP >= 8.4
- Composer

## Telepítés
```
composer install
```

## Demó futtatása
```
composer demo
```
A demó konfigurációból bootstrappel indul (PHP config: `src/Infrastructure/Config/data.php`), majd:
- Létrehoz 2 raktárat a config alapján
- Létrehoz 3 terméket (élelmiszer, elektronikai, háztartási) a config alapján
- Hozzáad készletet szétosztva a raktárak között
- Kipróbálja a kapacitáshiány és több raktárból történő kivétel eseteit

## Struktúra
- `src/Domain`: entitások, értékobjektumok, kivételek, szolgáltatások
- `src/Infrastructure`: InMemory tárolók, Config betöltés, Bootstrap wiring
- `bin/demo.php`: egyszerű CLI bemutató (Bootstrap használatával)

## Konfiguráció
- Alapértelmezett PHP config: `src/Infrastructure/Config/data.php`
- JSON is támogatott; használatához adja meg a JSON fájl elérési útját a `Bootstrap` konstruktorának.

## Tesztek futtatása
- Telepítés után futtasd: `composer test`
- PHPUnit konfiguráció: `phpunit.xml.dist`