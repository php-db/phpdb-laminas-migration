<?php

use Laminas\Db\Sql\Predicate\Predicate;
use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    $where->equalTo('a', 'b', Predicate::TYPE_IDENTIFIER);
}

?>
-----
<?php

use Laminas\Db\Sql\Predicate\Predicate;
use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    /** TODO(phpdb-migration) R18: The TYPE_* constants are removed. Use the matching Argument class instead. */
    /** TODO(phpdb-migration) S1: The type arguments are removed. Wrap an identifier in Argument\Identifier or a value in Argument\Value instead. */
    $where->equalTo('a', 'b', Predicate::TYPE_IDENTIFIER);
}

?>
