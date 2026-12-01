<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Where;

function filter(?Where $where): void
{
    $where?->in('a', [new Expression('NOW()')]);
}

?>
-----
<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Where;

function filter(?Where $where): void
{
    /** TODO(phpdb-migration) R9: An Expression inside an in() value list is a TypeError in phpdb. Build the condition with expression() instead. */
    $where?->in('a', [new Expression('NOW()')]);
}

?>
