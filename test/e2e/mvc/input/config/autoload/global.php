<?php

use Laminas\Db\Adapter\AdapterAbstractServiceFactory;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Adapter\AdapterServiceFactory;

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
        'abstract_factories' => [AdapterAbstractServiceFactory::class],
        'factories'          => [AdapterInterface::class => AdapterServiceFactory::class],
    ],
];
