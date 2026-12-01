<?php

use Laminas\Db\Sql\Where;

function filter(Where $where, string $status, $unknown, \ArrayObject $other): void
{
    $where->equalTo('status', $status);
    $where->equalTo('status', $unknown);
    $where->isNull('deleted_at');
    $other->offsetSet('a', null);
}
-----
<?php

use Laminas\Db\Sql\Where;

function filter(Where $where, string $status, $unknown, ArrayObject $other): void
{
    $where->equalTo('status', $status);
    $where->equalTo('status', $unknown);
    $where->isNull('deleted_at');
    $other->offsetSet('a', null);
}
