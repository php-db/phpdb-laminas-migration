<?php

use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\Where;

function filter(Where $where, Select $select): void
{
    $where->in('a', [1, 2]);
    $where->in('a', $select);
    $where->in(['a', 'b'], [[1, 2]]);
}
