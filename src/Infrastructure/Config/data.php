<?php

return [
    'brands' => [
        // name, quality (1..5)
        ['name' => 'Primo', 'quality' => 3],
        ['name' => 'LuxTech', 'quality' => 5],
    ],
    'products' => [
        // sku, name, price, brand (by name), type, attributes
        [
            'sku' => 'FOOD-001',
            'name' => 'Keksz',
            'price' => 499,
            'brand' => 'Primo',
            'type' => 'food',
            'attributes' => ['shelfLifeDays' => 180],
        ],
        [
            'sku' => 'ELEC-100',
            'name' => 'USB töltő',
            'price' => 2990,
            'brand' => 'LuxTech',
            'type' => 'electronic',
            'attributes' => ['warrantyMonths' => 24],
        ],
        [
            'sku' => 'HOME-777',
            'name' => 'Felmosó vödör',
            'price' => 3990,
            'brand' => 'Primo',
            'type' => 'household',
            'attributes' => ['volumeLiters' => 12.5],
        ],
    ],
    'warehouses' => [
        // id, name, address, capacity, initial stock (optional)
        [
            'id' => 'W1',
            'name' => 'Központi',
            'address' => 'Budapest, Fő utca 1.',
            'capacity' => 10,
            'stock' => [
                // filled later by demo through distributor; keep empty by default
            ],
        ],
        [
            'id' => 'W2',
            'name' => 'Külső',
            'address' => 'Budaörs, Raktár u. 2.',
            'capacity' => 8,
            'stock' => [],
        ],
    ],
];
