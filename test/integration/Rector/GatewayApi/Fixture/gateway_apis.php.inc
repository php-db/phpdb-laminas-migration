<?php

use Laminas\Db\Adapter\Driver\DriverInterface;
use Laminas\Db\Adapter\ParameterContainer;
use Laminas\Db\Metadata\Metadata;
use Laminas\Db\Metadata\Object\ColumnObject;
use Laminas\Db\RowGateway\RowGateway;
use Laminas\Db\TableGateway\Feature\MetadataFeature;

function inspect(DriverInterface $driver, ParameterContainer $parameters, ColumnObject $column, $adapter): void
{
    $platform = $driver->getDatabasePlatformName();
    $parameters->merge(['id' => 1]);
    $nullable = $column->isNullable();
    $metadata = new Metadata($adapter);
    $row = new RowGateway('id', 'users');
    $feature = new MetadataFeature();
}

?>
-----
<?php

use Laminas\Db\Adapter\Driver\DriverInterface;
use Laminas\Db\Adapter\ParameterContainer;
use Laminas\Db\Metadata\Metadata;
use Laminas\Db\Metadata\Object\ColumnObject;
use Laminas\Db\RowGateway\RowGateway;
use Laminas\Db\TableGateway\Feature\MetadataFeature;

function inspect(DriverInterface $driver, ParameterContainer $parameters, ColumnObject $column, $adapter): void
{
    /** TODO(phpdb-migration) R34: getDatabasePlatformName() is removed. Use $adapter->getPlatform()->getName() instead. */
    $platform = $driver->getDatabasePlatformName();
    /** TODO(phpdb-migration) R29: ParameterContainer::merge() is removed. Use setFromArray(), or offsetSet() for each parameter to keep its errata and maximum length. */
    $parameters->merge(['id' => 1]);
    $nullable = $column->getIsNullable();
    /** TODO(phpdb-migration) R31: This metadata class is removed. Use the Metadata\Source class from your driver package, for example PhpDb\Mysql\Metadata\Source, or get MetadataInterface from the container. */
    $metadata = new Metadata($adapter);
    /** TODO(phpdb-migration) R28: RowGateway requires an adapter or Sql object as its third argument in phpdb. */
    $row = new RowGateway('id', 'users');
    /** TODO(phpdb-migration) R28: MetadataFeature requires a MetadataInterface in phpdb, for example your driver's Metadata\Source. */
    $feature = new MetadataFeature();
}

?>
