<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Predicate\NotIn;
use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\Where;

function filter(Where $where, Select $select): void
{
    $where->in('a', [1, new Expression('NOW()')]);
    $where->notIn(['a', 'b'], $select);
    $predicate = new NotIn(['a', 'b'], $select);
}

?>
-----
<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Predicate\NotIn;
use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\Where;

function filter(Where $where, Select $select): void
{
    /** TODO(phpdb-migration) R9: An Expression inside an in() value list is a TypeError in phpdb. Build the condition with expression() instead. */
    $where->in('a', [1, new Expression('NOW()')]);
    /** TODO(phpdb-migration) R33: A multi-column in() with a subselect is a TypeError in phpdb. Use expression('(?, ?) IN ?', [...]) instead. */
    $where->notIn(['a', 'b'], $select);
    /** TODO(phpdb-migration) R33: A multi-column in() with a subselect is a TypeError in phpdb. Use expression('(?, ?) IN ?', [...]) instead. */
    $predicate = new NotIn(['a', 'b'], $select);
}

?>
