<?php

use Laminas\Db\Sql\Ddl\Column\Column;
use Laminas\Db\Sql\Ddl\Column\Varchar;

function columns(Column $column, string $storage): void
{
    $name = new Varchar('name', 255, false, null, ['storage' => ' memory ', 'comment' => 'tape']);
    $column->setOption('format', 'Dynamic');
    $column->setOption('storage', $storage);
    $column->setOptions([5 => 'tape', 'storage' => 5]);
    $other = new ArrayObject(['storage' => 'tape']);
    $callable = $column->setOption(...);
}
