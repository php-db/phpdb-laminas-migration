<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\Where;

function filter(Where $where, Select $select): void
{
    $where->equalTo('total', $select);
    $where->expression('? > ?', [$select, 5]);
    $sum = new Expression('COALESCE(?, 0)', [$select]);
}

?>
-----
<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\Where;

function filter(Where $where, Select $select): void
{
    $where->equalTo('total', new \PhpDb\Sql\Argument\Select($select));
    $where->expression('? > ?', [new \PhpDb\Sql\Argument\Select($select), 5]);
    $sum = new Expression('COALESCE(?, 0)', [new \PhpDb\Sql\Argument\Select($select)]);
}

?>
