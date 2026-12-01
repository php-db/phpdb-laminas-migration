<?php

use Laminas\Db\Sql\Ddl\Column\Varchar;
use Laminas\Db\Sql\TableIdentifier;
use Laminas\Db\Sql\Where;

function build(TableIdentifier $table, Where $where, array $values, array $arguments): void
{
    $schema = $table->getSchema();
    $name = new Varchar('name', 255);
    $where->in('id', [1, 2]);
    $where->in(identifier: 'id');
    $where->in(...$arguments);
    $in = $where->in(...);
    $other = new ArrayObject();
}
