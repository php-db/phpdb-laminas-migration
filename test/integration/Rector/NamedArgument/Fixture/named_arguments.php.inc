<?php

use Laminas\Db\Adapter\Adapter;
use Laminas\Db\Adapter\Driver\DriverInterface;
use Laminas\Db\Adapter\ParameterContainer;
use Laminas\Db\ResultSet\HydratingResultSet;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\Sql\Predicate\Expression;

function build(DriverInterface $driver, $platform, $prototype, ParameterContainer $parameters): void
{
    $adapter = new Adapter($driver, $platform, queryResultPrototype: $prototype);
    $expression = new Expression('a = ?', valueParameter: [1]);
    $rows = new ResultSet(arrayObjectPrototype: $prototype);
    $hydrated = new HydratingResultSet(objectPrototype: $prototype);
    $parameters->offsetSet(name: 'id', value: 5);
    $id = $parameters?->offsetGet(name: 'id');
}

?>
-----
<?php

use PhpDb\Adapter\Driver\DriverInterface;
use PhpDb\Adapter\ParameterContainer;
use PhpDb\Adapter\Adapter;
use PhpDb\Sql\Predicate\Expression;
use PhpDb\ResultSet\ResultSet;
use PhpDb\ResultSet\HydratingResultSet;

function build(DriverInterface $driver, $platform, $prototype, ParameterContainer $parameters): void
{
    $adapter = new Adapter($driver, $platform, queryResultSetPrototype: $prototype);
    $expression = new Expression('a = ?', parameters: [1]);
    $rows = new ResultSet(rowPrototype: $prototype);
    $hydrated = new HydratingResultSet(rowPrototype: $prototype);
    $parameters->offsetSet(offset: 'id', value: 5);
    $id = $parameters?->offsetGet(offset: 'id');
}

?>
