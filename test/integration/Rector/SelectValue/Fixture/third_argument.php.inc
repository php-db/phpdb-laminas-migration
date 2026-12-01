<?php

use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\Where;

function filter(Where $where, Select $select): void
{
    $where->equalTo('a', 'b', $select);
}

?>
-----
<?php

use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\Where;

function filter(Where $where, Select $select): void
{
    /** TODO(phpdb-migration) S1: The type arguments are removed. Wrap an identifier in Argument\Identifier or a value in Argument\Value instead. */
    $where->equalTo('a', 'b', $select);
}

?>
