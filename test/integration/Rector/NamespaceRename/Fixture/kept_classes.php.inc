<?php

use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Sql\Sql;
use Laminas\Db\Sql\Where;

function findUser(AdapterInterface $adapter, \Zend\Db\Sql\Predicate\Expression $expression): Where
{
    $sql = new Sql($adapter);

    return new Where([$expression]);
}

?>
-----
<?php

use PhpDb\Adapter\AdapterInterface;
use PhpDb\Sql\Predicate\Expression;
use PhpDb\Sql\Where;
use PhpDb\Sql\Sql;

function findUser(AdapterInterface $adapter, Expression $expression): Where
{
    $sql = new Sql($adapter);

    return new Where([$expression]);
}

?>
