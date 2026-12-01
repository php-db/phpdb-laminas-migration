<?php

use PhpDb\Container\AbstractAdapterInterfaceFactory;
use PhpDb\Adapter\AdapterInterface;
use PhpDb\Container\AdapterInterfaceFactory;

/** TODO(phpdb-migration) R2: phpdb reads adapter config from AdapterInterface::class, not 'db', and nests connection settings under 'connection'; see the configuration page of the migration docs. */
return [
    'db' => [
        'driver'   => 'Pdo_Mysql',
        'dsn'      => 'mysql:dbname=album;host=localhost',
        'adapters' => [
            'reporting' => [
                'driver'   => 'Mysqli',
                'database' => 'reports',
            ],
        ],
    ],
    'service_manager' => [
        'abstract_factories' => [AbstractAdapterInterfaceFactory::class],
        'factories'          => [AdapterInterface::class => AdapterInterfaceFactory::class],
    ],
];
