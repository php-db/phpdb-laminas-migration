<?php

use Laminas\Db\Adapter\Adapter;
use Laminas\Db\Adapter\Driver\DriverInterface;

function create(DriverInterface $driver): Adapter
{
    return new Adapter($driver);
}

$config = [
    'db' => ['host' => 'localhost'],
    'cache' => ['driver' => 'redis'],
    'db_name' => ['driver' => 'x'],
    5 => ['driver' => 'x'],
    'db' => 'sqlite',
];

$other = new ArrayObject(['driver' => 'Pdo_Mysql']);
