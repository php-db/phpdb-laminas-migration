<?php

use Laminas\Db\Sql\Where;

final class Repository
{
    public function equalTo($left, $right)
    {
    }
}

function filter(Where $where, Repository $repository): void
{
    $where->equalTo(['a' => 'identifier', 'b' => 'value'], 5);
    $where->equalTo(['a' => 5], 5);
    $repository->equalTo(['a' => 'identifier'], 5);
}
