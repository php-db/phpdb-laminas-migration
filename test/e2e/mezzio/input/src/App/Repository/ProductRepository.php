<?php

namespace App\Repository;

use Laminas\Db\Adapter\Adapter;
use Laminas\Db\Adapter\Driver\DriverInterface;
use Laminas\Db\Adapter\Driver\Mysqli\Mysqli;
use Laminas\Db\Adapter\ParameterContainer;
use Laminas\Db\Adapter\Platform\Mysql;
use Laminas\Db\Metadata\Metadata;
use Laminas\Db\ResultSet\HydratingResultSet;
use Laminas\Db\RowGateway\RowGateway;
use Laminas\Db\Sql\TableIdentifier;

class ProductRepository
{
    public function connect(array $config): Adapter
    {
        return new Adapter($config);
    }

    public function connectDirectly($mysqli, DriverInterface $driver): Adapter
    {
        $adapter = new Adapter(new Mysqli($mysqli), new Mysql());
        $name = $driver->getDatabasePlatformName();

        return $adapter;
    }

    public function describe(Adapter $adapter, ParameterContainer $parameters, $prototype): void
    {
        $metadata = new Metadata($adapter);
        $parameters->merge(['sku' => 'A-1']);
        $rows = new HydratingResultSet(objectPrototype: $prototype);
        $row = new RowGateway('id', 'product');
    }

    public function archiveTable(TableIdentifier $table): void
    {
        $table->setSchema('archive');
    }
}
