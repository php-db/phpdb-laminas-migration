<?php

use Laminas\Db\Sql\Ddl\Column\Varchar;
use Laminas\Db\Sql\TableIdentifier;
use Laminas\Db\Sql\Where;

final class Collection
{
    public function in($identifier)
    {
    }
}

function build(TableIdentifier $table, Where $where, array $values, array $arguments, Collection $collection): void
{
    $schema = $table->getSchema();
    $name = new Varchar('name', 255);
    $where->in('id', [1, 2]);
    $where->in(identifier: 'id');
    $where->in(...$arguments);
    $in = $where->in(...);
    $other = new ArrayObject();
    $where->isNull('deleted_at');
    $collection->in('id');
}
