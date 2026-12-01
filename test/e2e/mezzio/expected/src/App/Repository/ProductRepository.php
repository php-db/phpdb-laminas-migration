<?php

namespace App\Repository;

use PhpDb\Adapter\Adapter;
use PhpDb\Adapter\Driver\DriverInterface;
use PhpDb\Mysql\Driver;
use PhpDb\Mysql\AdapterPlatform;
use PhpDb\Adapter\ParameterContainer;
use PhpDb\ResultSet\HydratingResultSet;
use PhpDb\RowGateway\RowGateway;
use PhpDb\Sql\TableIdentifier;
use Laminas\Db\Metadata\Metadata;

class ProductRepository
{
    public function connect(array $config): Adapter
    {
        /** TODO(phpdb-migration) R1: The Adapter no longer accepts a config array. Build it from a driver and platform, or get it from the container; see the configuration page of the migration docs. */
        return new Adapter($config);
    }

    public function connectDirectly($mysqli, DriverInterface $driver): Adapter
    {
        $adapter = new Adapter(new Driver($mysqli), new AdapterPlatform());
        /** TODO(phpdb-migration) R34: getDatabasePlatformName() is removed. Use $adapter->getPlatform()->getName() instead. */
        $name = $driver->getDatabasePlatformName();

        return $adapter;
    }

    public function describe(Adapter $adapter, ParameterContainer $parameters, $prototype): void
    {
        /** TODO(phpdb-migration) R31: This metadata class is removed. Use the Metadata\Source class from your driver package, for example PhpDb\Mysql\Metadata\Source, or get MetadataInterface from the container. */
        $metadata = new Metadata($adapter);
        /** TODO(phpdb-migration) R29: ParameterContainer::merge() is removed. Use setFromArray(), or offsetSet() for each parameter to keep its errata and maximum length. */
        $parameters->merge(['sku' => 'A-1']);
        $rows = new HydratingResultSet(rowPrototype: $prototype);
        /** TODO(phpdb-migration) R28: RowGateway requires an adapter or Sql object as its third argument in phpdb. */
        $row = new RowGateway('id', 'product');
    }

    public function archiveTable(TableIdentifier $table): void
    {
        /** TODO(phpdb-migration) R21: TableIdentifier is read-only: setTable(), setSchema() and hasSchema() are removed. Create a new TableIdentifier instead, and use getSchema() !== null for hasSchema(). */
        $table->setSchema('archive');
    }
}
