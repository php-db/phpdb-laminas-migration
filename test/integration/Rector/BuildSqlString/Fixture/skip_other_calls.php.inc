<?php

use Laminas\Db\Sql\Sql;

final class Renderer
{
    public function getSqlStringForSqlObject($object)
    {
    }
}

function render(Sql $sql, Renderer $renderer, $select, $adapter): void
{
    $other = $renderer->getSqlStringForSqlObject($select);
    $callable = $sql->getSqlStringForSqlObject(...);
    $none = $sql->getSqlStringForSqlObject();
    $sql2 = new Sql($adapter, 'users');
}
