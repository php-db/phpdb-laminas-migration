<?php

use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\Where;

function filter(Where $where, Select $select, $unknown): void
{
    $where->in('id', $select);
    $where->equalTo('total', $unknown);
    $where->equalTo('total', new \PhpDb\Sql\Argument\Select($select));
    $where->expression('?', $select);
    $callable = $where->equalTo(...);
    $other = new ArrayObject([$select]);
}
